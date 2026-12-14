<?php
if (PHP_SAPI !== "cli") {
    die();
}

try {
    define("NOT_CHECK_PERMISSIONS", true);
    define("NO_AGENT_CHECK", true);
    $_SERVER["DOCUMENT_ROOT"] = dirname(__DIR__, 2);
    require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

    if (!Bitrix\Main\Loader::includeModule("sale")) {
        throw new RuntimeException("Модуль sale недоступен");
    }

    $site = CSite::GetList($by = "sort", $order = "asc", ["ACTIVE" => "Y"])->Fetch();
    if (!$site) {
        throw new RuntimeException("Активный сайт не найден");
    }
    $siteId = $site["LID"];

    $personTypes = [];
    foreach ([
        ["CODE" => "lbtech_organization", "NAME" => "Организация", "SORT" => 100],
        ["CODE" => "lbtech_individual", "NAME" => "Частное лицо", "SORT" => 200],
    ] as $fields) {
        $existing = CSalePersonType::GetList(["SORT" => "ASC"], ["CODE" => $fields["CODE"], "LID" => $siteId])->Fetch();
        if ($existing) {
            $personTypes[$fields["CODE"]] = (int) $existing["ID"];
            continue;
        }

        $id = CSalePersonType::Add($fields + ["LID" => [$siteId], "ACTIVE" => "Y"]);
        if (!$id) {
            $exception = $APPLICATION->GetException();
            throw new RuntimeException("Не удалось создать тип покупателя: " . ($exception ? $exception->GetString() : $fields["CODE"]));
        }
        $personTypes[$fields["CODE"]] = $id;
    }

    $groups = [];
    $groupDefinitions = [
        "organization" => ["Организация", 100],
        "contacts" => ["Контактное лицо", 200],
        "receipt" => ["Получение", 300],
        "procurement" => ["Условия закупки", 400],
        "comment" => ["Комментарий и файлы", 500],
        "consent" => ["Согласие", 600],
    ];
    foreach ($personTypes as $personTypeId) {
        foreach ($groupDefinitions as $code => [$name, $sort]) {
            $existing = CSaleOrderPropsGroup::GetList(
                ["SORT" => "ASC"],
                ["PERSON_TYPE_ID" => $personTypeId, "NAME" => $name]
            )->Fetch();
            if ($existing) {
                $groups[$personTypeId][$code] = (int) $existing["ID"];
                continue;
            }

            $id = CSaleOrderPropsGroup::Add([
                "PERSON_TYPE_ID" => $personTypeId,
                "NAME" => $name,
                "SORT" => $sort,
            ]);
            if (!$id) {
                $exception = $APPLICATION->GetException();
                throw new RuntimeException("Не удалось создать группу свойств: " . ($exception ? $exception->GetString() : $name));
            }
            $groups[$personTypeId][$code] = $id;
        }
    }

    $propertyDefinitions = [
        "organization" => [
            ["INN", "ИНН — 10 или 12 цифр", "TEXT", "N", 110],
            ["COMPANY", "Название", "TEXT", "Y", 120, ["IS_PAYER" => "Y"]],
            ["KPP", "КПП — по желанию", "TEXT", "N", 130],
            ["ADDRESS", "Адрес — по желанию", "TEXT", "N", 140],
        ],
        "contacts" => [
            ["FIO", "ФИО", "TEXT", "Y", 210, ["IS_PROFILE_NAME" => "Y"]],
            ["PHONE", "Телефон", "TEXT", "Y", 220],
            ["EMAIL", "Почта", "TEXT", "Y", 230, ["IS_EMAIL" => "Y"]],
            ["POSITION", "Должность — по желанию", "TEXT", "N", 240],
        ],
        "receipt" => [
            ["CITY", "Город", "TEXT", "Y", 310],
            ["DELIVERY_METHOD", "Способ получения", "SELECT", "Y", 320, ["DEFAULT_VALUE" => "manager"]],
        ],
        "procurement" => [
            ["PROCUREMENT", "Условия закупки", "SELECT", "Y", 410, ["DEFAULT_VALUE" => "regular"]],
            ["TENDER", "ТЗ при тендере", "TEXTAREA", "N", 420, ["SIZE2" => 4]],
        ],
        "comment" => [
            ["COMMENT", "Комментарий", "TEXTAREA", "N", 510, ["SIZE2" => 4]],
            ["SPEC_FILE", "Схема, спецификация или карточка предприятия", "FILE", "N", 520],
            ["ENGINEER", "Свяжитесь со мной инженер", "CHECKBOX", "N", 530, ["DEFAULT_VALUE" => "N"]],
        ],
        "consent" => [
            ["CONSENT", "Согласен на обработку персональных данных и условия оферты и политики конфиденциальности", "CHECKBOX", "Y", 610, ["DEFAULT_VALUE" => "N"]],
        ],
    ];

    $propertyIds = [];
    foreach ($personTypes as $personTypeCode => $personTypeId) {
        foreach ($propertyDefinitions as $groupCode => $properties) {
            if ($personTypeCode === "lbtech_individual" && $groupCode === "organization") {
                continue;
            }
            foreach ($properties as [$code, $name, $type, $required, $sort, $extra]) {
                $fields = array_merge([
                    "PERSON_TYPE_ID" => $personTypeId,
                    "PROPS_GROUP_ID" => $groups[$personTypeId][$groupCode],
                    "CODE" => $code,
                    "NAME" => $name,
                    "TYPE" => $type,
                    "REQUIED" => $required,
                    "ACTIVE" => "Y",
                    "SORT" => $sort,
                    "USER_PROPS" => "N",
                    "IS_LOCATION" => "N",
                    "IS_LOCATION4TAX" => "N",
                    "IS_EMAIL" => "N",
                    "IS_PROFILE_NAME" => "N",
                    "IS_PAYER" => "N",
                    "IS_FILTERED" => "N",
                    "IS_ZIP" => "N",
                    "DEFAULT_VALUE" => "",
                ], $extra ?? []);
                if ($personTypeCode === "lbtech_individual" && $code === "FIO") {
                    $fields["IS_PAYER"] = "Y";
                }

                $existing = CSaleOrderProps::GetList(
                    ["SORT" => "ASC"],
                    ["PERSON_TYPE_ID" => $personTypeId, "CODE" => $code],
                    false,
                    false,
                    ["ID"]
                )->Fetch();
                if ($existing) {
                    $id = (int) $existing["ID"];
                    unset($fields["PERSON_TYPE_ID"]);
                    if (!CSaleOrderProps::Update($id, $fields)) {
                        $exception = $APPLICATION->GetException();
                        throw new RuntimeException("Не удалось обновить свойство $code: " . ($exception ? $exception->GetString() : "ошибка API"));
                    }
                } else {
                    $id = CSaleOrderProps::Add($fields);
                    if (!$id) {
                        $exception = $APPLICATION->GetException();
                        throw new RuntimeException("Не удалось создать свойство $code: " . ($exception ? $exception->GetString() : "ошибка API"));
                    }
                }
                $propertyIds[$personTypeCode][$code] = $id;
            }
        }
    }

    $variantDefinitions = [
        "DELIVERY_METHOD" => [
            ["manager", "Уточнит менеджер", 100],
            ["pickup", "Самовывоз", 200],
            ["transport", "Транспортная компания", 300],
            ["courier", "Курьер", 400],
        ],
        "PROCUREMENT" => [
            ["regular", "Обычная", 100],
            ["223", "223-ФЗ", 200],
            ["44", "44-ФЗ", 300],
        ],
    ];
    foreach ($propertyIds as $properties) {
        foreach ($variantDefinitions as $propertyCode => $variants) {
            if (!isset($properties[$propertyCode])) {
                continue;
            }
            foreach ($variants as [$value, $name, $sort]) {
                $existing = CSaleOrderPropsVariant::GetList(
                    ["SORT" => "ASC"],
                    ["ORDER_PROPS_ID" => $properties[$propertyCode], "VALUE" => $value]
                )->Fetch();
                $fields = [
                    "ORDER_PROPS_ID" => $properties[$propertyCode],
                    "VALUE" => $value,
                    "NAME" => $name,
                    "SORT" => $sort,
                ];
                if ($existing) {
                    CSaleOrderPropsVariant::Update($existing["ID"], $fields);
                } elseif (!CSaleOrderPropsVariant::Add($fields)) {
                    $exception = $APPLICATION->GetException();
                    throw new RuntimeException("Не удалось создать вариант $propertyCode: " . ($exception ? $exception->GetString() : $value));
                }
            }
        }
    }

    $paymentFields = [
        "NAME" => "Счёт менеджеру",
        "PSA_NAME" => "Счёт менеджеру",
        "CODE" => "lbtech_manager_invoice",
        "XML_ID" => "LBTECH_MANAGER_INVOICE",
        "SORT" => 100,
        "ACTIVE" => "Y",
        "ACTION_FILE" => "bill",
        "DESCRIPTION" => "Менеджер проверит состав заявки и пришлёт счёт или коммерческое предложение.",
        "NEW_WINDOW" => "N",
        "HAVE_PAYMENT" => "Y",
        "HAVE_ACTION" => "N",
        "HAVE_RESULT" => "N",
        "HAVE_PREPAY" => "N",
        "HAVE_PRICE" => "N",
        "HAVE_RESULT_RECEIVE" => "N",
        "ALLOW_EDIT_PAYMENT" => "N",
        "IS_CASH" => "N",
        "AUTO_CHANGE_1C" => "N",
        "CAN_PRINT_CHECK" => "N",
        "ENTITY_REGISTRY_TYPE" => Bitrix\Sale\Registry::REGISTRY_TYPE_ORDER,
    ];
    $payment = Bitrix\Sale\PaySystem\Manager::getList([
        "select" => ["ID"],
        "filter" => ["=XML_ID" => "LBTECH_MANAGER_INVOICE"],
    ])->fetch();
    $paymentResult = $payment
        ? Bitrix\Sale\PaySystem\Manager::update($payment["ID"], $paymentFields)
        : Bitrix\Sale\PaySystem\Manager::add($paymentFields);
    if (!$paymentResult->isSuccess()) {
        throw new RuntimeException("Не удалось настроить офлайн-оплату: " . implode("; ", $paymentResult->getErrorMessages()));
    }
    $paymentId = $paymentResult->getId();

    $deliveryFields = [
        "NAME" => "Уточнит менеджер",
        "ACTIVE" => "Y",
        "SORT" => 100,
        "DESCRIPTION" => "Способ, стоимость и срок получения подтвердит менеджер.",
        "CLASS_NAME" => "\\Bitrix\\Sale\\Delivery\\Services\\Configurable",
        "CURRENCY" => "RUB",
        "PARENT_ID" => 0,
        "XML_ID" => "LBTECH_MANAGER_DELIVERY",
        "CONFIG" => [
            "MAIN" => [
                "CURRENCY" => "RUB",
                "PRICE" => 0,
                "PERIOD" => ["FROM" => 0, "TO" => 0, "TYPE" => "D"],
            ],
        ],
    ];
    $delivery = Bitrix\Sale\Delivery\Services\Table::getRow([
        "select" => ["ID"],
        "filter" => ["=XML_ID" => "LBTECH_MANAGER_DELIVERY"],
    ]);
    $deliveryResult = $delivery
        ? Bitrix\Sale\Delivery\Services\Manager::update($delivery["ID"], $deliveryFields)
        : Bitrix\Sale\Delivery\Services\Manager::add($deliveryFields);
    if (!$deliveryResult->isSuccess()) {
        throw new RuntimeException("Не удалось настроить получение: " . implode("; ", $deliveryResult->getErrorMessages()));
    }

    echo "Типы покупателей: ", implode(", ", $personTypes), PHP_EOL;
    echo "Офлайн-оплата: ", $paymentId, PHP_EOL;
    echo "Получение: ", $deliveryResult->getId(), PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ": " . $error->getMessage() . PHP_EOL);
    exit(1);
}
