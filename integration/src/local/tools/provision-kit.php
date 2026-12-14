<?php
if (PHP_SAPI !== "cli") {
    die();
}

try {
    define("NOT_CHECK_PERMISSIONS", true);
    define("NO_AGENT_CHECK", true);
    $_SERVER["DOCUMENT_ROOT"] = dirname(__DIR__, 2);
    require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
    foreach (["iblock", "catalog"] as $module) {
        if (!Bitrix\Main\Loader::includeModule($module)) {
            throw new RuntimeException("Модуль $module недоступен");
        }
    }

    $iblock = Bitrix\Iblock\IblockTable::getList([
        "select" => ["ID"],
        "filter" => ["IBLOCK_TYPE_ID" => "lbtech", "CODE" => "catalog_kits"],
    ])->fetch();
    $manager = new CIBlock();
    $kitsId = $iblock ? (int) $iblock["ID"] : $manager->Add([
        "IBLOCK_TYPE_ID" => "lbtech",
        "LID" => ["s1"],
        "CODE" => "catalog_kits",
        "NAME" => "Комплекты каталога",
        "ACTIVE" => "Y",
        "LIST_PAGE_URL" => "/catalog/",
        "DETAIL_PAGE_URL" => "",
    ]);
    if (!$kitsId) {
        throw new RuntimeException("Не удалось создать catalog_kits: " . $manager->LAST_ERROR);
    }
    $manager->SetPermission($kitsId, [2 => "R"]);

    $propertyManager = new CIBlockProperty();
    $properties = [
        ["SERIES", "Серия", "E", "N", ["LINK_IBLOCK_ID" => lbtechIblockId("catalog")]],
        ["COMPONENT_NAME", "Состав: название", "S", "Y", []],
        ["COMPONENT_META", "Состав: артикул и параметры", "S", "Y", []],
        ["COMPONENT_QUANTITY", "Состав: количество", "S", "Y", []],
    ];
    foreach ($properties as [$code, $name, $type, $multiple, $extra] ) {
        $existing = CIBlockProperty::GetList([], ["IBLOCK_ID" => $kitsId, "CODE" => $code])->Fetch();
        if ($existing) {
            continue;
        }
        $fields = array_merge([
            "IBLOCK_ID" => $kitsId,
            "CODE" => $code,
            "NAME" => $name,
            "PROPERTY_TYPE" => $type,
            "MULTIPLE" => $multiple,
            "SORT" => 100,
            "ACTIVE" => "Y",
        ], $extra ?? []);
        if (!$propertyManager->Add($fields)) {
            throw new RuntimeException("Не удалось создать $code: " . $propertyManager->LAST_ERROR);
        }
    }

    $series = CIBlockElement::GetList([], ["IBLOCK_ID" => lbtechIblockId("catalog"), "CODE" => "cage-30"], false, false, ["ID"])->Fetch();
    if (!$series) {
        throw new RuntimeException("Серия cage-30 не найдена");
    }
    $existingKit = CIBlockElement::GetList([], ["IBLOCK_ID" => $kitsId, "CODE" => "cage-30-lens-kit"], false, false, ["ID"])->Fetch();
    if ($existingKit) {
        $kitId = (int) $existingKit["ID"];
    } else {
        $picture = CFile::MakeFileArray($_SERVER["DOCUMENT_ROOT"] . "/local/templates/lbtech/images/series-cage-60.jpg");
        $picture["description"] = "Узел крепления линзы Cage 30";
        $elementManager = new CIBlockElement();
        $kitId = $elementManager->Add([
            "IBLOCK_ID" => $kitsId,
            "CODE" => "cage-30-lens-kit",
            "NAME" => "Узел крепления линзы Ø 30 мм — Cage 30",
            "ACTIVE" => "Y",
            "PREVIEW_PICTURE" => $picture,
            "PROPERTY_VALUES" => [
                "SERIES" => $series["ID"],
                "COMPONENT_NAME" => ["Фиксированная оправа Cage 30", "Тубус SM1, 1 дюйм", "Стопорное кольцо SM1", "Линза Ø 30 мм по выбору"],
                "COMPONENT_META" => ["LLS-C30-FR · Ø30 · Cage", "SM1L10 · SM1", "SM1RR · SM1", "Из таблицы моделей · Ø30"],
                "COMPONENT_QUANTITY" => ["1 шт.", "1 шт.", "2 шт.", "по выбору"],
            ],
        ]);
        if (!$kitId) {
            throw new RuntimeException("Не удалось создать комплект: " . $elementManager->LAST_ERROR);
        }
    }

    $productManager = new CCatalogProduct();
    if (!$productManager->GetByID($kitId)) {
        $productManager->Add(["ID" => $kitId, "QUANTITY" => 0]);
    }
    $group = Bitrix\Catalog\GroupTable::getList(["select" => ["ID"], "filter" => ["BASE" => "Y"]])->fetch();
    if (!$group) {
        throw new RuntimeException("Базовая группа цен не найдена");
    }
    $priceFilter = ["PRODUCT_ID" => $kitId, "CATALOG_GROUP_ID" => $group["ID"], "CURRENCY" => "RUB"];
    if (!Bitrix\Catalog\PriceTable::getList(["select" => ["ID"], "filter" => $priceFilter])->fetch()) {
        $priceManager = new CPrice();
        if (!$priceManager->Add($priceFilter + ["PRICE" => 0])) {
            throw new RuntimeException("Не удалось создать внутреннюю цену комплекта");
        }
    }

    echo "Комплект готов, ID=", $kitId, PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
