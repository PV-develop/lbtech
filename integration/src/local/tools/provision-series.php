<?php
if (PHP_SAPI !== "cli") {
    die();
}

try {
    define("NOT_CHECK_PERMISSIONS", true);
    define("NO_AGENT_CHECK", true);
    $_SERVER["DOCUMENT_ROOT"] = dirname(__DIR__, 2);
    require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
    if (!Bitrix\Main\Loader::includeModule("iblock") || !Bitrix\Main\Loader::includeModule("catalog")) {
        throw new RuntimeException("Модули iblock/catalog недоступны");
    }

    function seriesIblock(string $code, string $name): int
    {
        $existing = Bitrix\Iblock\IblockTable::getList([
            "select" => ["ID"],
            "filter" => ["IBLOCK_TYPE_ID" => "lbtech", "CODE" => $code],
        ])->fetch();
        $manager = new CIBlock();
        $id = $existing ? (int) $existing["ID"] : $manager->Add([
            "IBLOCK_TYPE_ID" => "lbtech",
            "LID" => ["s1"],
            "CODE" => $code,
            "NAME" => $name,
            "ACTIVE" => "Y",
            "SORT" => 100,
            "LIST_PAGE_URL" => "/catalog/",
            "SECTION_PAGE_URL" => "/catalog/#SECTION_CODE_PATH#/",
            "DETAIL_PAGE_URL" => "/catalog/#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать $code: " . $manager->LAST_ERROR);
        }
        $manager->SetPermission($id, [2 => "R"]);
        return (int) $id;
    }

    function seriesProperty(int $iblockId, string $code, string $name, string $type = "S", array $extra = []): int
    {
        $existing = CIBlockProperty::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => $code])->Fetch();
        if ($existing) {
            if (isset($extra["SEARCHABLE"]) && $existing["SEARCHABLE"] !== $extra["SEARCHABLE"]) {
                $manager = new CIBlockProperty();
                $manager->Update((int) $existing["ID"], ["SEARCHABLE" => $extra["SEARCHABLE"]]);
            }
            return (int) $existing["ID"];
        }
        $manager = new CIBlockProperty();
        $id = $manager->Add(array_merge([
            "IBLOCK_ID" => $iblockId,
            "CODE" => $code,
            "NAME" => $name,
            "ACTIVE" => "Y",
            "PROPERTY_TYPE" => $type,
            "IS_REQUIRED" => "N",
            "MULTIPLE" => "N",
            "SORT" => 100,
        ], $extra));
        if (!$id) {
            throw new RuntimeException("Не удалось создать свойство $code: " . $manager->LAST_ERROR);
        }
        return (int) $id;
    }

    function seriesPicture(string $filename, string $alt): array
    {
        $path = $_SERVER["DOCUMENT_ROOT"] . "/local/templates/lbtech/images/" . $filename;
        if (!is_file($path)) {
            throw new RuntimeException("Изображение не найдено: $filename");
        }
        $picture = CFile::MakeFileArray($path);
        $picture["description"] = $alt;
        return $picture;
    }

    function ensureInternalPrice(int $productId): void
    {
        $group = Bitrix\Catalog\GroupTable::getList([
            "select" => ["ID"],
            "filter" => ["BASE" => "Y"],
        ])->fetch();
        if (!$group) {
            $created = Bitrix\Catalog\GroupTable::add(["NAME" => "Базовая цена", "BASE" => "Y", "SORT" => 100]);
            if (!$created->isSuccess()) {
                throw new RuntimeException("Не удалось создать базовую группу цен");
            }
            $group = ["ID" => $created->getId()];
        }
        $filter = ["PRODUCT_ID" => $productId, "CATALOG_GROUP_ID" => $group["ID"], "CURRENCY" => "RUB"];
        $existing = Bitrix\Catalog\PriceTable::getList(["select" => ["ID"], "filter" => $filter])->fetch();
        if (!$existing) {
            $priceManager = new CPrice();
            $result = $priceManager->Add($filter + ["PRICE" => 0]);
            if (!$result) {
                throw new RuntimeException("Не удалось создать внутреннюю цену");
            }
        }
    }

    $catalogId = lbtechIblockId("catalog");
    $offersId = seriesIblock("catalog_offers", "Модели и модификации");
    $linkPropertyId = seriesProperty($offersId, "CML2_LINK", "Серия", "E", ["LINK_IBLOCK_ID" => $catalogId]);
    foreach ([
        ["SEAT", "Посадка"],
        ["STANDARD", "Стандарт"],
        ["THORLABS", "Аналог Thorlabs", "S", ["SEARCHABLE" => "Y"]],
        ["STOCK_TEXT", "Текст наличия"],
    ] as $property) {
        seriesProperty($offersId, ...$property);
    }
    seriesProperty($catalogId, "SERIES_CODE", "Код серии");
    seriesProperty($catalogId, "BRAND", "Бренд");
    seriesProperty($catalogId, "BENEFITS", "Преимущества", "S", ["MULTIPLE" => "Y"]);
    seriesProperty($catalogId, "SPECS", "Характеристики серии", "S", ["MULTIPLE" => "Y", "WITH_DESCRIPTION" => "Y"]);
    seriesProperty($catalogId, "GALLERY", "Галерея серии", "F", ["MULTIPLE" => "Y"]);
    seriesProperty($catalogId, "COMPATIBLE_SERIES", "Совместимые серии", "E", ["LINK_IBLOCK_ID" => $catalogId, "MULTIPLE" => "Y"]);
    seriesProperty($catalogId, "ANALOG_SERIES", "Аналоги серии", "E", ["LINK_IBLOCK_ID" => $catalogId, "MULTIPLE" => "Y", "WITH_DESCRIPTION" => "Y"]);
    seriesProperty($catalogId, "DOCUMENTS", "Документация серии", "F", ["MULTIPLE" => "Y"]);
    seriesProperty($catalogId, "DOCUMENT_NAMES", "Названия документов", "S", ["MULTIPLE" => "Y"]);

    $result = Bitrix\Catalog\CatalogIblockTable::update($catalogId, [
        "PRODUCT_IBLOCK_ID" => 0,
        "SKU_PROPERTY_ID" => 0,
    ]);
    if (!$result->isSuccess()) {
        throw new RuntimeException("Не удалось нормализовать основной каталог: " . implode("; ", $result->getErrorMessages()));
    }
    $offersCatalog = Bitrix\Catalog\CatalogIblockTable::getList(["filter" => ["IBLOCK_ID" => $offersId]])->fetch();
    if (!$offersCatalog) {
        $catalogManager = new CCatalog();
        $result = $catalogManager->Add([
            "IBLOCK_ID" => $offersId,
            "PRODUCT_IBLOCK_ID" => $catalogId,
            "SKU_PROPERTY_ID" => $linkPropertyId,
            "YANDEX_EXPORT" => "N",
            "SUBSCRIPTION" => "N",
        ]);
        if (!$result) {
            throw new RuntimeException("Не удалось зарегистрировать каталог SKU");
        }
    }

    $series = CIBlockElement::GetList([], ["IBLOCK_ID" => $catalogId, "CODE" => "cage-30"], false, false, ["ID"])->Fetch();
    if (!$series) {
        throw new RuntimeException("Серия cage-30 не найдена");
    }
    $seriesId = (int) $series["ID"];
    $elementManager = new CIBlockElement();
    $result = $elementManager->Update($seriesId, [
        "DETAIL_TEXT_TYPE" => "html",
        "DETAIL_TEXT" => "<p>Cage-система 30 мм предназначена для сборки жёстких оптических схем из совместимых держателей, линз, зеркал и других компонентов. Единый стандарт посадочных элементов упрощает юстировку и последующую модернизацию установки.</p><p>Серия подходит для научных исследований, учебных лабораторий и инженерных разработок. Компоненты можно использовать в схемах интерферометрии, лазерной обработки, микроскопии и квантовых исследований.</p>",
    ]);
    if (!$result) {
        throw new RuntimeException("Не удалось обновить описание серии: " . $elementManager->LAST_ERROR);
    }
    $elementManager->SetPropertyValuesEx($seriesId, $catalogId, [
        "SERIES_CODE" => "LLS-C30",
        "BRAND" => "LLS",
        "BENEFITS" => [
            "Единый стандарт для жёсткой сборки оптической схемы",
            "Совместимые держатели, тубусы и адаптеры",
            "Габаритный чертёж для проверки посадочных размеров",
            "Готовые комплекты и аналоги Thorlabs",
        ],
        "SPECS" => [
            ["VALUE" => "30 мм", "DESCRIPTION" => "Стандарт системы"],
            ["VALUE" => "Держатели, тубусы, адаптеры и аксессуары", "DESCRIPTION" => "Тип компонентов"],
            ["VALUE" => "SM1", "DESCRIPTION" => "Резьбовой стандарт"],
            ["VALUE" => "Анодированный алюминий / нержавеющая сталь", "DESCRIPTION" => "Материал конструкции"],
        ],
        "GALLERY" => [
            seriesPicture("catalog-scientific-systems.jpg", "Cage-система 30 мм в лабораторной установке"),
            seriesPicture("cage-system-drawing.svg", "Габаритный чертёж Cage-системы 30 мм"),
            seriesPicture("series-cage-60.jpg", "Cage-система с оптическими держателями"),
            seriesPicture("catalog-optomechanics.jpg", "Оптомеханические держатели в установке"),
        ],
    ]);

    $models = [
        ["ARTICLE" => "LLS-C30-01", "THORLABS" => "CP02", "STOCK_TEXT" => "На складе", "QUANTITY" => 10],
        ["ARTICLE" => "LLS-C30-02", "THORLABS" => "CP03", "STOCK_TEXT" => "На складе", "QUANTITY" => 8],
        ["ARTICLE" => "LLS-C30-03", "THORLABS" => "—", "STOCK_TEXT" => "15.12.2026", "QUANTITY" => 0],
        ["ARTICLE" => "LLS-C30-04", "THORLABS" => "CP08", "STOCK_TEXT" => "На складе", "QUANTITY" => 6],
        ["ARTICLE" => "LLS-C30-05", "THORLABS" => "CP12", "STOCK_TEXT" => "22.12.2026", "QUANTITY" => 0],
        ["ARTICLE" => "LLS-C30-06", "THORLABS" => "—", "STOCK_TEXT" => "На складе", "QUANTITY" => 4],
    ];
    $productManager = new CCatalogProduct();
    foreach ($models as $model) {
        $code = strtolower($model["ARTICLE"]);
        $existing = CIBlockElement::GetList([], ["IBLOCK_ID" => $offersId, "CODE" => $code], false, false, ["ID"])->Fetch();
        if ($existing) {
            continue;
        }
        $id = $elementManager->Add([
            "IBLOCK_ID" => $offersId,
            "CODE" => $code,
            "NAME" => $model["ARTICLE"],
            "ACTIVE" => "Y",
            "SORT" => 100,
            "PROPERTY_VALUES" => [
                "CML2_LINK" => $seriesId,
                "SEAT" => "Ø 30 мм",
                "STANDARD" => "SM1",
                "THORLABS" => $model["THORLABS"],
                "STOCK_TEXT" => $model["STOCK_TEXT"],
            ],
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать модель " . $model["ARTICLE"] . ": " . $elementManager->LAST_ERROR);
        }
        if (!$productManager->GetByID($id)) {
            $productManager->Add(["ID" => $id, "QUANTITY" => $model["QUANTITY"]]);
        }
        echo "  + модель ", $model["ARTICLE"], PHP_EOL;
    }

    foreach ($models as $model) {
        $item = CIBlockElement::GetList([], ["IBLOCK_ID" => $offersId, "CODE" => strtolower($model["ARTICLE"])], false, false, ["ID"])->Fetch();
        if ($item) {
            ensureInternalPrice((int) $item["ID"]);
        }
    }

    foreach ([
        ["DIAMETER", "Диаметр, мм"],
        ["FOCAL", "Фокусное расстояние, мм"],
        ["MATERIAL", "Материал"],
        ["WAVE_MIN", "Покрытие от, нм"],
        ["WAVE_MAX", "Покрытие до, нм"],
    ] as $property) {
        seriesProperty($offersId, ...$property);
    }

    $lensModels = [
        ["SERIES" => "lls-pl", "ARTICLE" => "LLS-PL25-50", "DIAMETER" => 25.4, "FOCAL" => 50, "MATERIAL" => "N-BK7", "WAVE_MIN" => 350, "WAVE_MAX" => 2000, "THORLABS" => "LA1131", "STOCK_TEXT" => "На складе", "QUANTITY" => 10],
        ["SERIES" => "lls-pl", "ARTICLE" => "LLS-PL25-100", "DIAMETER" => 25.4, "FOCAL" => 100, "MATERIAL" => "N-BK7", "WAVE_MIN" => 350, "WAVE_MAX" => 2000, "THORLABS" => "LA1608", "STOCK_TEXT" => "На складе", "QUANTITY" => 8],
        ["SERIES" => "lls-pl", "ARTICLE" => "LLS-PL50-100", "DIAMETER" => 50, "FOCAL" => 100, "MATERIAL" => "N-BK7", "WAVE_MIN" => 350, "WAVE_MAX" => 2000, "THORLABS" => "LA1979", "STOCK_TEXT" => "Под заказ", "QUANTITY" => 0],
        ["SERIES" => "lls-pl", "ARTICLE" => "LLS-PL50-150UV", "DIAMETER" => 50, "FOCAL" => 150, "MATERIAL" => "Кварц", "WAVE_MIN" => 200, "WAVE_MAX" => 2500, "THORLABS" => "—", "STOCK_TEXT" => "На складе", "QUANTITY" => 5],
        ["SERIES" => "lls-pl-ht", "ARTICLE" => "LLS-PL25-75UV", "DIAMETER" => 25.4, "FOCAL" => 75, "MATERIAL" => "Кварц", "WAVE_MIN" => 200, "WAVE_MAX" => 2500, "THORLABS" => "LA4225", "STOCK_TEXT" => "На складе", "QUANTITY" => 6],
        ["SERIES" => "lls-pl-ht", "ARTICLE" => "LLS-PL25-150HT", "DIAMETER" => 25.4, "FOCAL" => 150, "MATERIAL" => "N-BK7", "WAVE_MIN" => 400, "WAVE_MAX" => 1100, "THORLABS" => "LA1509", "STOCK_TEXT" => "Под заказ", "QUANTITY" => 0],
        ["SERIES" => "lls-pl-ht", "ARTICLE" => "LLS-PL50-200UV", "DIAMETER" => 50, "FOCAL" => 200, "MATERIAL" => "Кварц", "WAVE_MIN" => 200, "WAVE_MAX" => 2500, "THORLABS" => "—", "STOCK_TEXT" => "На складе", "QUANTITY" => 4],
        ["SERIES" => "lls-pl-ht", "ARTICLE" => "LLS-PL50-250NIR", "DIAMETER" => 50, "FOCAL" => 250, "MATERIAL" => "N-BK7", "WAVE_MIN" => 650, "WAVE_MAX" => 1050, "THORLABS" => "LA1908", "STOCK_TEXT" => "Под заказ", "QUANTITY" => 0],
    ];
    $seriesIds = [];
    foreach (["lls-pl", "lls-pl-ht"] as $seriesCode) {
        $series = CIBlockElement::GetList([], ["IBLOCK_ID" => $catalogId, "CODE" => $seriesCode], false, false, ["ID", "NAME"])->Fetch();
        if (!$series) {
            throw new RuntimeException("Серия $seriesCode не найдена");
        }
        $seriesIds[$seriesCode] = (int) $series["ID"];
        $elementManager->SetPropertyValuesEx($series["ID"], $catalogId, [
            "SERIES_CODE" => $seriesCode === "lls-pl" ? "LLS-PL" : "LLS-PL HT",
            "BRAND" => "LLS",
            "BENEFITS" => [
                "Модели для фокусировки коллимированного излучения",
                "Выбор диаметра, фокусного расстояния, материала и покрытия",
            ],
        ]);
    }
    foreach ($lensModels as $model) {
        $code = strtolower($model["ARTICLE"]);
        $existing = CIBlockElement::GetList([], ["IBLOCK_ID" => $offersId, "CODE" => $code], false, false, ["ID"])->Fetch();
        $modelId = $existing ? (int) $existing["ID"] : 0;
        if (!$modelId) {
            $modelId = $elementManager->Add([
                "IBLOCK_ID" => $offersId,
                "CODE" => $code,
                "NAME" => $model["ARTICLE"],
                "ACTIVE" => "Y",
                "SORT" => 100,
                "PROPERTY_VALUES" => [
                    "CML2_LINK" => $seriesIds[$model["SERIES"]],
                    "DIAMETER" => $model["DIAMETER"],
                    "FOCAL" => $model["FOCAL"],
                    "MATERIAL" => $model["MATERIAL"],
                    "WAVE_MIN" => $model["WAVE_MIN"],
                    "WAVE_MAX" => $model["WAVE_MAX"],
                    "THORLABS" => $model["THORLABS"],
                    "STOCK_TEXT" => $model["STOCK_TEXT"],
                ],
            ]);
            if (!$modelId) {
                throw new RuntimeException("Не удалось создать модель " . $model["ARTICLE"] . ": " . $elementManager->LAST_ERROR);
            }
            echo "  + модель ", $model["ARTICLE"], PHP_EOL;
        }
        if (!$productManager->GetByID($modelId)) {
            $productManager->Add(["ID" => $modelId, "QUANTITY" => $model["QUANTITY"]]);
        }
        ensureInternalPrice($modelId);
    }

    foreach (["lls-pl" => "lls-pl-ht", "lls-pl-ht" => "lls-pl"] as $seriesCode => $analogCode) {
        $elementManager->SetPropertyValuesEx($seriesIds[$seriesCode], $catalogId, [
            "ANALOG_SERIES" => [[
                "VALUE" => $seriesIds[$analogCode],
                "DESCRIPTION" => "Другие фокусные расстояния и диапазоны покрытия",
            ]],
        ]);
    }

    $compatibleIds = [];
    foreach (["mt", "ts", "rails"] as $compatibleCode) {
        $compatible = CIBlockElement::GetList([], ["IBLOCK_ID" => $catalogId, "CODE" => $compatibleCode, "ACTIVE" => "Y"], false, false, ["ID"])->Fetch();
        if ($compatible) {
            $compatibleIds[] = (int) $compatible["ID"];
        }
    }
    $elementManager->SetPropertyValuesEx($seriesId, $catalogId, [
        "COMPATIBLE_SERIES" => $compatibleIds,
        "DOCUMENTS" => [seriesPicture("cage-system-drawing.svg", "Габаритный чертёж и посадочные размеры")],
        "DOCUMENT_NAMES" => ["Габаритный чертёж и посадочные размеры"],
    ]);

    $offerItems = CIBlockElement::GetList([], ["IBLOCK_ID" => $offersId], false, false, ["ID"]);
    while ($offer = $offerItems->Fetch()) {
        CIBlockElement::UpdateSearch((int) $offer["ID"], true);
    }

    echo "Серии и SKU готовы", PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ": " . $error->getMessage() . PHP_EOL);
    exit(1);
}
