<?php
if (PHP_SAPI !== "cli") {
    die();
}

try {
    define("NOT_CHECK_PERMISSIONS", true);
    define("NO_AGENT_CHECK", true);
    $_SERVER["DOCUMENT_ROOT"] = dirname(__DIR__, 2);
    require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
    if (!Bitrix\Main\Loader::includeModule("iblock")) {
        throw new RuntimeException("Модуль iblock недоступен");
    }

    $existing = Bitrix\Iblock\IblockTable::getList([
        "select" => ["ID"],
        "filter" => ["IBLOCK_TYPE_ID" => "lbtech", "CODE" => "requests"],
    ])->fetch();
    $manager = new CIBlock();
    $iblockId = $existing ? (int) $existing["ID"] : $manager->Add([
        "IBLOCK_TYPE_ID" => "lbtech",
        "LID" => ["s1"],
        "CODE" => "requests",
        "NAME" => "Заявки на спецификацию",
        "ACTIVE" => "Y",
        "SORT" => 100,
        "INDEX_ELEMENT" => "N",
        "INDEX_SECTION" => "N",
        "LIST_PAGE_URL" => "",
        "SECTION_PAGE_URL" => "",
        "DETAIL_PAGE_URL" => "",
    ]);
    if (!$iblockId) {
        throw new RuntimeException("Не удалось создать инфоблок заявок: " . $manager->LAST_ERROR);
    }

    $propertyManager = new CIBlockProperty();
    foreach ([
        ["FULL_NAME", "Имя", "S"],
        ["CONTACT", "Телефон или почта", "S"],
        ["CONSENT", "Согласие на обработку", "S"],
        ["SOURCE_PAGE", "Страница отправки", "S"],
        ["REQUEST_TYPE", "Тип заявки", "S"],
        ["SOURCE_QUERY", "Исходный запрос", "S"],
        ["SCENARIO", "Сценарий подбора", "S"],
        ["ARTICLES", "Артикулы и количество", "S"],
        ["PRODUCT_TYPE", "Тип изделия", "S"],
        ["WAVELENGTH", "Длина волны", "S"],
        ["SIZE", "Размер", "S"],
        ["MATERIAL", "Материал", "S"],
        ["COATING", "Покрытие", "S"],
        ["CIRCULATION", "Тираж", "S"],
        ["TASK", "Задача", "S"],
        ["DEADLINE", "Срок", "S"],
        ["POWER", "Мощность", "S"],
        ["BUDGET", "Бюджет", "S"],
        ["TOPIC", "Тема обращения", "S"],
        ["ORDER_NUMBER", "Номер заказа", "S"],
        ["ORGANIZATION", "Компания", "S"],
        ["COUNTRY", "Страна", "S"],
        ["SITE", "Сайт", "S"],
        ["INN", "ИНН", "S"],
        ["SPEC_FILE", "Файл спецификации", "F"],
    ] as [$code, $name, $type]) {
        $property = CIBlockProperty::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => $code])->Fetch();
        if ($property) {
            continue;
        }
        $id = $propertyManager->Add([
            "IBLOCK_ID" => $iblockId,
            "CODE" => $code,
            "NAME" => $name,
            "ACTIVE" => "Y",
            "PROPERTY_TYPE" => $type,
            "IS_REQUIRED" => "N",
            "MULTIPLE" => "N",
            "SORT" => 100,
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать свойство $code: " . $propertyManager->LAST_ERROR);
        }
    }

    echo "Инфоблок заявок готов", PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ": " . $error->getMessage() . PHP_EOL);
    exit(1);
}
