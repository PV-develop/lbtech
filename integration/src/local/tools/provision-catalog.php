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

    function catalogIblock(): int
    {
        $existing = Bitrix\Iblock\IblockTable::getList([
            "select" => ["ID"],
            "filter" => ["IBLOCK_TYPE_ID" => "lbtech", "CODE" => "catalog"],
        ])->fetch();
        $manager = new CIBlock();
        $id = $existing ? (int) $existing["ID"] : $manager->Add([
            "IBLOCK_TYPE_ID" => "lbtech",
            "LID" => ["s1"],
            "CODE" => "catalog",
            "NAME" => "Торговый каталог",
            "ACTIVE" => "Y",
            "SORT" => 100,
            "LIST_PAGE_URL" => "/#catalog",
            "SECTION_PAGE_URL" => "/#catalog",
            "DETAIL_PAGE_URL" => "/#series",
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать торговый каталог: " . $manager->LAST_ERROR);
        }
        $manager->SetPermission($id, [2 => "R"]);
        $manager->Update($id, [
            "LIST_PAGE_URL" => "/catalog/",
            "SECTION_PAGE_URL" => "/catalog/#SECTION_CODE_PATH#/",
            "DETAIL_PAGE_URL" => "/catalog/#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
            "INDEX_SECTION" => "Y",
        ]);

        $catalog = Bitrix\Catalog\CatalogIblockTable::getList(["filter" => ["IBLOCK_ID" => $id]])->fetch();
        if (!$catalog) {
            $catalogManager = new CCatalog();
            $result = $catalogManager->Add([
                "IBLOCK_ID" => $id,
                "YANDEX_EXPORT" => "N",
                "SUBSCRIPTION" => "N",
            ]);
            if (!$result) {
                throw new RuntimeException("Не удалось зарегистрировать торговый каталог");
            }
        }
        return (int) $id;
    }

    function ensureSectionField(int $iblockId, string $code, string $name, string $type): void
    {
        $entity = "IBLOCK_" . $iblockId . "_SECTION";
        $manager = new CUserTypeEntity();
        $existing = $manager->GetList([], ["ENTITY_ID" => $entity, "FIELD_NAME" => $code])->Fetch();
        if ($existing) {
            return;
        }
        $id = $manager->Add([
            "ENTITY_ID" => $entity,
            "FIELD_NAME" => $code,
            "USER_TYPE_ID" => $type,
            "SORT" => 100,
            "MULTIPLE" => "N",
            "MANDATORY" => "N",
            "SHOW_FILTER" => "N",
            "SHOW_IN_LIST" => "Y",
            "EDIT_IN_LIST" => "Y",
            "IS_SEARCHABLE" => "N",
            "SETTINGS" => $type === "boolean" ? ["DEFAULT_VALUE" => 0, "DISPLAY" => "CHECKBOX"] : [],
            "EDIT_FORM_LABEL" => ["ru" => $name],
            "LIST_COLUMN_LABEL" => ["ru" => $name],
            "LIST_FILTER_LABEL" => ["ru" => $name],
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать поле $code");
        }
    }

    function ensureCatalogProperty(int $iblockId, string $code, string $name, string $type = "S", array $values = []): void
    {
        $existing = CIBlockProperty::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => $code])->Fetch();
        if ($existing) {
            return;
        }
        $manager = new CIBlockProperty();
        $id = $manager->Add([
            "IBLOCK_ID" => $iblockId,
            "CODE" => $code,
            "NAME" => $name,
            "ACTIVE" => "Y",
            "PROPERTY_TYPE" => $type,
            "LIST_TYPE" => $type === "L" ? "L" : null,
            "IS_REQUIRED" => "N",
            "MULTIPLE" => "N",
            "SORT" => 100,
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать свойство $code: " . $manager->LAST_ERROR);
        }
        $sort = 100;
        $enumManager = new CIBlockPropertyEnum();
        foreach ($values as $value) {
            $fields = is_array($value) ? $value : ["VALUE" => $value];
            if (!$enumManager->Add($fields + ["PROPERTY_ID" => $id, "SORT" => $sort])) {
                throw new RuntimeException("Не удалось создать значение свойства $code");
            }
            $sort += 100;
        }
    }

    function catalogProperties(int $iblockId, array $values): array
    {
        foreach ($values as $code => $value) {
            $property = CIBlockProperty::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => $code])->Fetch();
            if (!$property || $property["PROPERTY_TYPE"] !== "L" || !is_string($value)) {
                continue;
            }
            $enum = CIBlockPropertyEnum::GetList([], ["IBLOCK_ID" => $iblockId, "PROPERTY_CODE" => $code, "VALUE" => $value])->Fetch();
            if (!$enum) {
                throw new RuntimeException("Не найдено значение $value свойства $code");
            }
            $values[$code] = (int) $enum["ID"];
        }
        return $values;
    }

    function catalogPicture(string $filename, string $alt): array
    {
        $path = $_SERVER["DOCUMENT_ROOT"] . "/local/templates/lbtech/images/" . $filename;
        if (!is_file($path)) {
            throw new RuntimeException("Изображение не найдено: $filename");
        }
        $picture = CFile::MakeFileArray($path);
        $picture["description"] = $alt;
        return $picture;
    }

    function catalogSectionId(int $iblockId, string $code): int
    {
        $row = Bitrix\Iblock\SectionTable::getList([
            "select" => ["ID"],
            "filter" => ["IBLOCK_ID" => $iblockId, "CODE" => $code],
        ])->fetch();
        if (!$row) {
            throw new RuntimeException("Раздел не найден: $code");
        }
        return (int) $row["ID"];
    }

    function seedCatalogSections(int $iblockId, array $sections): void
    {
        $manager = new CIBlockSection();
        foreach ($sections as $section) {
            $existing = Bitrix\Iblock\SectionTable::getList([
                "select" => ["ID"],
                "filter" => ["IBLOCK_ID" => $iblockId, "CODE" => $section["CODE"]],
            ])->fetch();
            if ($existing) {
                continue;
            }
            $fields = [
                "IBLOCK_ID" => $iblockId,
                "IBLOCK_SECTION_ID" => !empty($section["PARENT"]) ? catalogSectionId($iblockId, $section["PARENT"]) : 0,
                "CODE" => $section["CODE"],
                "NAME" => $section["NAME"],
                "ACTIVE" => "Y",
                "SORT" => $section["SORT"],
                "UF_SHOW_HOME" => $section["SHOW_HOME"] ?? 1,
                "UF_HOME_FEATURED" => $section["FEATURED"] ?? 0,
                "UF_HOME_SORT" => $section["SORT"],
                "UF_ICON" => $section["ICON"],
                "UF_IS_SOLUTION" => 0,
                "UF_SOLUTION_SORT" => 0,
            ];
            if (!empty($section["IMAGE"])) {
                $picture = catalogPicture($section["IMAGE"], $section["NAME"]);
                $fields["PICTURE"] = $picture;
                $fields["UF_HOME_IMAGE"] = $picture;
            }
            $id = $manager->Add($fields);
            if (!$id) {
                throw new RuntimeException("Не удалось создать раздел " . $section["CODE"] . ": " . $manager->LAST_ERROR);
            }
            echo "  + раздел ", $section["NAME"], PHP_EOL;
        }
    }

    function seedCatalogSeries(int $iblockId, array $series): void
    {
        $manager = new CIBlockElement();
        $productManager = new CCatalogProduct();
        foreach ($series as $item) {
            $existing = CIBlockElement::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => $item["CODE"]], false, false, ["ID"])->Fetch();
            if ($existing) {
                continue;
            }
            $id = $manager->Add([
                "IBLOCK_ID" => $iblockId,
                "IBLOCK_SECTION_ID" => catalogSectionId($iblockId, $item["SECTION"]),
                "CODE" => $item["CODE"],
                "NAME" => $item["NAME"],
                "ACTIVE" => "Y",
                "SORT" => $item["SORT"],
                "PREVIEW_TEXT_TYPE" => "text",
                "PREVIEW_PICTURE" => catalogPicture($item["IMAGE"], $item["ALT"]),
                "PROPERTY_VALUES" => catalogProperties($iblockId, array_filter([
                    "SHOW_ON_HOME" => ($item["SHOW_ON_HOME"] ?? "Y") === "Y" ? "Y" : null,
                    "HOME_SORT" => $item["SORT"],
                    "AVAILABILITY" => $item["AVAILABILITY"],
                    "MATERIAL" => $item["MATERIAL"] ?? null,
                ], static fn($value) => $value !== null)),
            ]);
            if (!$id) {
                throw new RuntimeException("Не удалось создать серию " . $item["CODE"] . ": " . $manager->LAST_ERROR);
            }
            if (!$productManager->GetByID($id)) {
                $productManager->Add(["ID" => $id, "QUANTITY" => 0]);
            }
            echo "  + серия ", $item["NAME"], PHP_EOL;
        }
    }

    $iblockId = catalogIblock();
    foreach ([
        ["UF_SHOW_HOME", "Показывать на главной", "boolean"],
        ["UF_HOME_FEATURED", "Приоритетное направление", "boolean"],
        ["UF_HOME_SORT", "Сортировка на главной", "integer"],
        ["UF_HOME_IMAGE", "Изображение для главной", "file"],
        ["UF_ICON", "Код иконки", "string"],
        ["UF_IS_SOLUTION", "Показывать как решение", "boolean"],
        ["UF_SOLUTION_IMAGE", "Изображение решения", "file"],
        ["UF_SOLUTION_SORT", "Сортировка решения", "integer"],
    ] as $field) {
        ensureSectionField($iblockId, ...$field);
    }
    ensureCatalogProperty($iblockId, "SHOW_ON_HOME", "Показывать на главной", "L", ["Y"]);
    ensureCatalogProperty($iblockId, "HOME_SORT", "Сортировка на главной", "N");
    ensureCatalogProperty($iblockId, "AVAILABILITY", "Доступность", "L", ["В наличии", "Не в наличии"]);
    ensureCatalogProperty($iblockId, "MATERIAL", "Материал", "L", [
        ["VALUE" => "N-BK7", "XML_ID" => "bk7"],
        ["VALUE" => "Кварц", "XML_ID" => "quartz"],
        ["VALUE" => "CaF₂", "XML_ID" => "caf2"],
    ]);

    seedCatalogSections($iblockId, [
        ["CODE" => "optomechanics", "NAME" => "Оптомеханика", "SORT" => 100, "FEATURED" => 1, "ICON" => "optomechanics", "IMAGE" => "catalog-optomechanics-cutout.png"],
        ["CODE" => "optical-components", "NAME" => "Оптические компоненты", "SORT" => 200, "FEATURED" => 1, "ICON" => "optical-components", "IMAGE" => "catalog-optical-components-cutout.png"],
        ["CODE" => "scientific-systems", "NAME" => "Научные системы и комплекты", "SORT" => 300, "FEATURED" => 1, "ICON" => "scientific-systems", "IMAGE" => "catalog-scientific-systems-cutout.png"],
        ["CODE" => "fiber-optics", "NAME" => "Волоконная оптика и компоненты", "SORT" => 400, "FEATURED" => 1, "ICON" => "fiber-optics", "IMAGE" => "catalog-fiber-optics-cutout.png"],
        ["CODE" => "motion-control", "NAME" => "Управление перемещением", "SORT" => 500, "ICON" => "motion-control"],
        ["CODE" => "photodetection", "NAME" => "Фотодетектирование и анализ", "SORT" => 600, "ICON" => "photodetection"],
        ["CODE" => "laboratory-tools", "NAME" => "Лабораторный инструмент", "SORT" => 700, "ICON" => "laboratory-tools"],
        ["CODE" => "quantum-optics", "NAME" => "Квантовая оптика", "SORT" => 800, "ICON" => "quantum-optics"],
        ["CODE" => "micro-nano-optics", "NAME" => "Микро- и нанооптика", "SORT" => 900, "ICON" => "micro-nano-optics"],
        ["CODE" => "optical-systems", "NAME" => "Оптические системы", "SORT" => 1000, "ICON" => "optical-systems"],
        ["CODE" => "light-sources", "NAME" => "Источники света", "SORT" => 1100, "ICON" => "light-sources"],
        ["CODE" => "optical-tables", "NAME" => "Оптические столы и плиты", "SORT" => 1200, "ICON" => "optical-tables"],
        ["CODE" => "modulation", "NAME" => "Модуляция излучения", "SORT" => 1300, "ICON" => "modulation", "SHOW_HOME" => 0],
        ["CODE" => "lenses", "NAME" => "Линзы", "PARENT" => "optical-components", "SORT" => 100, "ICON" => "optical-components", "SHOW_HOME" => 0, "IMAGE" => "catalog-optical-components-cutout.png"],
        ["CODE" => "plano-convex-lenses", "NAME" => "Плосковыпуклые линзы", "PARENT" => "lenses", "SORT" => 100, "ICON" => "optical-components", "SHOW_HOME" => 0, "IMAGE" => "catalog-optical-components-cutout.png"],
    ]);

    foreach ([
        ["quantum-optics", "solution-glass-quantum.webp", 100],
        ["micro-nano-optics", "solution-glass-nano.webp", 200],
        ["optical-systems", "solution-glass-laser.webp", 300],
        ["fiber-optics", "solution-glass-fiber.webp", 400],
        ["scientific-systems", "solution-glass-education.webp", 500],
    ] as [$code, $image, $sort]) {
        $section = Bitrix\Iblock\SectionTable::getList([
            "select" => ["ID", "NAME"],
            "filter" => ["IBLOCK_ID" => $iblockId, "CODE" => $code],
        ])->fetch();
        if (!$section) {
            throw new RuntimeException("Раздел решения не найден: $code");
        }
        $sectionManager = new CIBlockSection();
        $result = $sectionManager->Update((int) $section["ID"], [
            "UF_IS_SOLUTION" => 1,
            "UF_SOLUTION_IMAGE" => catalogPicture($image, $section["NAME"]),
            "UF_SOLUTION_SORT" => $sort,
        ]);
        if (!$result) {
            throw new RuntimeException("Не удалось обновить решение $code: " . $sectionManager->LAST_ERROR);
        }
    }

    seedCatalogSeries($iblockId, [
        ["CODE" => "cage-30", "NAME" => "Cage-системы 30 мм", "SECTION" => "scientific-systems", "SORT" => 100, "IMAGE" => "catalog-scientific-systems.jpg", "ALT" => "Cage-система 30 мм в лабораторной установке", "AVAILABILITY" => "В наличии"],
        ["CODE" => "cage-16", "NAME" => "Cage-системы 16 мм", "SECTION" => "scientific-systems", "SORT" => 200, "IMAGE" => "series-cage-16.jpg", "ALT" => "Компоненты Cage-системы 16 мм на оптическом столе", "AVAILABILITY" => "Не в наличии"],
        ["CODE" => "cage-60", "NAME" => "Cage-системы 60 мм", "SECTION" => "scientific-systems", "SORT" => 300, "IMAGE" => "series-cage-60.jpg", "ALT" => "Cage-система 60 мм с оптическими держателями", "AVAILABILITY" => "В наличии"],
        ["CODE" => "mt", "NAME" => "Высокостабильные держатели серии MT", "SECTION" => "optomechanics", "SORT" => 400, "IMAGE" => "catalog-optomechanics.jpg", "ALT" => "Высокостабильные держатели серии MT", "AVAILABILITY" => "Не в наличии"],
        ["CODE" => "ts", "NAME" => "Термостабильные держатели серии TS", "SECTION" => "optomechanics", "SORT" => 500, "IMAGE" => "series-ts.jpg", "ALT" => "Термостабильный держатель серии TS", "AVAILABILITY" => "В наличии"],
        ["CODE" => "rails", "NAME" => "Оптические рельсы", "SECTION" => "optomechanics", "SORT" => 600, "IMAGE" => "series-rails.jpg", "ALT" => "Оптическая рельса с держателем", "AVAILABILITY" => "Не в наличии"],
        ["CODE" => "plano-vis", "NAME" => "N-BK7 VIS", "SECTION" => "lenses", "SORT" => 700, "IMAGE" => "catalog-optical-components.jpg", "ALT" => "Линзы серии N-BK7 VIS", "AVAILABILITY" => "В наличии", "MATERIAL" => "N-BK7", "SHOW_ON_HOME" => "N"],
        ["CODE" => "aspheric-al", "NAME" => "Асферические AL", "SECTION" => "lenses", "SORT" => 710, "IMAGE" => "series-ts.jpg", "ALT" => "Асферические линзы серии AL", "AVAILABILITY" => "В наличии", "MATERIAL" => "N-BK7", "SHOW_ON_HOME" => "N"],
        ["CODE" => "quartz-uv", "NAME" => "Кварцевые UV", "SECTION" => "lenses", "SORT" => 720, "IMAGE" => "series-cage-16.jpg", "ALT" => "Кварцевые линзы серии UV", "AVAILABILITY" => "Не в наличии", "MATERIAL" => "Кварц", "SHOW_ON_HOME" => "N"],
        ["CODE" => "caf2-ir", "NAME" => "CaF₂ IR", "SECTION" => "lenses", "SORT" => 730, "IMAGE" => "series-rails.jpg", "ALT" => "Линзы CaF₂ серии IR", "AVAILABILITY" => "В наличии", "MATERIAL" => "CaF₂", "SHOW_ON_HOME" => "N"],
        ["CODE" => "achromatic-ach", "NAME" => "Ахроматические ACH", "SECTION" => "lenses", "SORT" => 740, "IMAGE" => "catalog-optomechanics.jpg", "ALT" => "Ахроматические линзы серии ACH", "AVAILABILITY" => "Не в наличии", "MATERIAL" => "N-BK7", "SHOW_ON_HOME" => "N"],
        ["CODE" => "quartz-uv-fs", "NAME" => "Кварцевые UV FS", "SECTION" => "lenses", "SORT" => 750, "IMAGE" => "catalog-scientific-systems.jpg", "ALT" => "Кварцевые линзы серии UV FS", "AVAILABILITY" => "В наличии", "MATERIAL" => "Кварц", "SHOW_ON_HOME" => "N"],
        ["CODE" => "lls-pl", "NAME" => "LLS-PL", "SECTION" => "plano-convex-lenses", "SORT" => 100, "IMAGE" => "catalog-optical-components.jpg", "ALT" => "Плосковыпуклые линзы LLS-PL", "AVAILABILITY" => "В наличии", "SHOW_ON_HOME" => "N"],
        ["CODE" => "lls-pl-ht", "NAME" => "LLS-PL HT", "SECTION" => "plano-convex-lenses", "SORT" => 200, "IMAGE" => "series-ts.jpg", "ALT" => "Плосковыпуклые линзы LLS-PL HT", "AVAILABILITY" => "В наличии", "SHOW_ON_HOME" => "N"],
    ]);

    $sectionManager = new CIBlockSection();
    $sections = CIBlockSection::GetList([], ["IBLOCK_ID" => $iblockId], false, ["ID"]);
    while ($section = $sections->Fetch()) {
        $sectionManager->UpdateSearch((int) $section["ID"], true);
    }

    echo "Торговый каталог готов", PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ": " . $error->getMessage() . PHP_EOL);
    exit(1);
}
