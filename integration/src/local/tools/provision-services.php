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

    function serviceIblock(string $code, string $name): int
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
            "LIST_PAGE_URL" => "/services/",
            "SECTION_PAGE_URL" => "",
            "DETAIL_PAGE_URL" => "/services/#ELEMENT_CODE#/",
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать $code: " . $manager->LAST_ERROR);
        }
        $manager->SetPermission($id, [2 => "R"]);
        $manager->Update($id, ["DETAIL_PAGE_URL" => "/services/#ELEMENT_CODE#/"]);
        return (int) $id;
    }

    function serviceProperty(int $iblockId, string $code, string $name, string $type = "S", array $extra = []): void
    {
        $existing = CIBlockProperty::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => $code])->Fetch();
        if ($existing) {
            return;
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
    }

    function serviceImage(string $filename, string $alt): array
    {
        $path = $_SERVER["DOCUMENT_ROOT"] . "/local/templates/lbtech/images/" . $filename;
        if (!is_file($path)) {
            throw new RuntimeException("Изображение не найдено: $filename");
        }
        $picture = CFile::MakeFileArray($path);
        $picture["description"] = $alt;
        return $picture;
    }

    $servicesId = serviceIblock("services", "Услуги");
    foreach ([
        ["HERO_TITLE", "Заголовок услуги"],
        ["HERO_TEXT", "Описание услуги"],
        ["HERO_IMAGE", "Изображение услуги", "F"],
        ["CAPABILITIES", "Возможности", "S", ["MULTIPLE" => "Y"]],
        ["QUALITY_IMAGES", "Галерея качества", "F", ["MULTIPLE" => "Y"]],
        ["QUALITY_BLANKS", "Бланки качества", "F", ["MULTIPLE" => "Y"]],
    ] as $property) {
        serviceProperty($servicesId, ...$property);
    }
    $worksId = serviceIblock("service_works", "Примеры работ");
    serviceProperty($worksId, "SERVICE", "Услуга", "E", ["LINK_IBLOCK_ID" => $servicesId]);
    serviceProperty($worksId, "TEXT", "Описание работы");
    serviceProperty($worksId, "TERM", "Срок");
    serviceProperty($worksId, "IMAGE", "Изображение", "F");

    $services = [
        [
            "CODE" => "custom-optics",
            "NAME" => "Изготовление оптики на заказ",
            "SORT" => 100,
            "HERO_TITLE" => "Изготовление оптики на заказ",
            "HERO_TEXT" => "Производство компонентов по чертежу: от проверки исходных данных до контроля и передачи партии.",
            "HERO_IMAGE" => "hero-stock-laser-lab.jpg",
            "DETAIL_TEXT" => "<p>Заказная оптика начинается с проверки не только геометрии, но и условий работы компонента: длины волны, мощности, среды и способа крепления. Это позволяет согласовать реалистичные допуски и метод контроля.</p><p>Если изготовление не требуется, инженер предложит ближайшую каталожную позицию или аналог с отмеченными отличиями.</p>",
            "CAPABILITIES" => [
                "Тираж|от 1 шт.|Единичные изделия и серийные партии по плановому графику.",
                "Точность формы|По ТЗ|Фиксируем и проверяем согласованные параметры и допуски.",
                "Материалы|N-BK7, кварц, CaF₂, ZnSe|И другие оптические материалы. Можно указать только рабочий диапазон — материал подберём.",
                "Диаметры|Стандартные и нестандартные|Размеры по чертежу, с учётом посадки и допусков.",
            ],
            "QUALITY_IMAGES" => ["hero-stock-lab-equipment.jpg", "hero-stock-optics-inspection.jpg", "hero-stock-microscope.jpg"],
            "QUALITY_BLANKS" => ["quality-blank-plan.jpg", "quality-protocol-blank.jpg", "quality-blank-batch.jpg"],
        ],
        [
            "CODE" => "assembly-adjustment",
            "NAME" => "Сборка и юстировка схем",
            "SORT" => 200,
            "HERO_TITLE" => "Сборка и юстировка оптических схем",
            "HERO_TEXT" => "Разбор схемы, подбор компонентов, сборка и точная юстировка лабораторной установки.",
            "HERO_IMAGE" => "solution-quantum.png",
            "DETAIL_TEXT" => "<p>Инженер разбирает установку на функциональные узлы, проверяет совместимость компонентов и собирает схему с учётом дальнейшей настройки.</p><p>Работа завершается юстировкой и передачей спецификации с контрольными параметрами.</p>",
            "CAPABILITIES" => [],
            "QUALITY_IMAGES" => [],
            "QUALITY_BLANKS" => [],
        ],
        [
            "CODE" => "laboratory-turnkey",
            "NAME" => "Оснащение лабораторий под ключ",
            "SORT" => 300,
            "HERO_TITLE" => "Оснащение лабораторий под ключ",
            "HERO_TEXT" => "От задачи и планировки до спецификации и запуска рабочих мест.",
            "HERO_IMAGE" => "solution-microscopy.png",
            "DETAIL_TEXT" => "<p>Оснащаем лаборатории по задаче: от анализа рабочих процессов и планировки до единой спецификации оборудования и запуска рабочих мест.</p><p>Порядок работы, состав и документы согласуются до начала проекта.</p>",
            "CAPABILITIES" => [],
            "QUALITY_IMAGES" => [],
            "QUALITY_BLANKS" => [],
        ],
    ];
    $elementManager = new CIBlockElement();
    $serviceIds = [];
    foreach ($services as $item) {
        $existing = CIBlockElement::GetList([], ["IBLOCK_ID" => $servicesId, "CODE" => $item["CODE"]], false, false, ["ID"])->Fetch();
        $fields = [
            "IBLOCK_ID" => $servicesId,
            "CODE" => $item["CODE"],
            "NAME" => $item["NAME"],
            "ACTIVE" => "Y",
            "SORT" => $item["SORT"],
            "PREVIEW_TEXT_TYPE" => "text",
            "PREVIEW_TEXT" => $item["HERO_TEXT"],
            "DETAIL_TEXT_TYPE" => "html",
            "DETAIL_TEXT" => $item["DETAIL_TEXT"],
            "PROPERTY_VALUES" => [
                "HERO_TITLE" => $item["HERO_TITLE"],
                "HERO_TEXT" => $item["HERO_TEXT"],
                "HERO_IMAGE" => serviceImage($item["HERO_IMAGE"], $item["HERO_TITLE"]),
                "CAPABILITIES" => $item["CAPABILITIES"],
                "QUALITY_IMAGES" => array_map(fn($image) => serviceImage($image, $item["HERO_TITLE"]), $item["QUALITY_IMAGES"]),
                "QUALITY_BLANKS" => array_map(fn($image) => serviceImage($image, "Бланк контроля качества"), $item["QUALITY_BLANKS"]),
            ],
        ];
        if ($existing) {
            $result = $elementManager->Update((int) $existing["ID"], $fields);
            $id = $result ? (int) $existing["ID"] : 0;
        } else {
            $id = $elementManager->Add($fields);
        }
        if (!$id) {
            throw new RuntimeException("Не удалось сохранить услугу {$item["CODE"]}: " . $elementManager->LAST_ERROR);
        }
        $serviceIds[$item["CODE"]] = $id;
    }

    $works = [
        ["CODE" => "custom-lens", "SERVICE" => "custom-optics", "NAME" => "Нестандартная линза", "TEXT" => "Нестандартный диаметр и покрытие по техническому заданию.", "TERM" => "15 рабочих дней", "IMAGE" => "catalog-optical-components.jpg"],
        ["CODE" => "custom-mirror", "SERVICE" => "custom-optics", "NAME" => "Зеркало с покрытием", "TEXT" => "Заданная форма и рабочий диапазон по чертежу.", "TERM" => "18 рабочих дней", "IMAGE" => "series-ts.jpg"],
        ["CODE" => "custom-microoptics", "SERVICE" => "custom-optics", "NAME" => "Серия микрооптики", "TEXT" => "Согласованные допуски и контроль каждой партии.", "TERM" => "Срок по согласованию", "IMAGE" => "catalog-optical-components-new.png"],
        ["CODE" => "drawing-lens", "SERVICE" => "", "NAME" => "Линза по чертежу", "TEXT" => "Нестандартный диаметр и покрытие под рабочий диапазон.", "TERM" => "15 рабочих дней", "IMAGE" => "catalog-optical-components.jpg"],
        ["CODE" => "turnkey-scheme", "SERVICE" => "", "NAME" => "Оптическая схема под ключ", "TEXT" => "Подбор компонентов, сборка и юстировка установки.", "TERM" => "10 рабочих дней", "IMAGE" => "hero-optical-bench.jpg"],
        ["CODE" => "education-workplaces", "SERVICE" => "", "NAME" => "Учебные рабочие места", "TEXT" => "Типовые комплекты и единая спецификация оборудования.", "TERM" => "Срок по проекту", "IMAGE" => "solution-microscopy.png"],
    ];
    foreach ($works as $item) {
        $existing = CIBlockElement::GetList([], ["IBLOCK_ID" => $worksId, "CODE" => $item["CODE"]], false, false, ["ID"])->Fetch();
        $fields = [
            "IBLOCK_ID" => $worksId,
            "CODE" => $item["CODE"],
            "NAME" => $item["NAME"],
            "ACTIVE" => "Y",
            "SORT" => 100,
            "PROPERTY_VALUES" => [
                "SERVICE" => $item["SERVICE"] !== "" ? $serviceIds[$item["SERVICE"]] : null,
                "TEXT" => $item["TEXT"],
                "TERM" => $item["TERM"],
                "IMAGE" => serviceImage($item["IMAGE"], $item["NAME"]),
            ],
        ];
        if ($existing) {
            $result = $elementManager->Update((int) $existing["ID"], $fields);
            $id = $result ? (int) $existing["ID"] : 0;
        } else {
            $id = $elementManager->Add($fields);
        }
        if (!$id) {
            throw new RuntimeException("Не удалось сохранить работу {$item["CODE"]}: " . $elementManager->LAST_ERROR);
        }
    }

    $faqId = lbtechIblockId("faq");
    $faqProperty = CIBlockProperty::GetList([], ["IBLOCK_ID" => $faqId, "CODE" => "RELATED_SERVICES"])->Fetch();
    if (!$faqProperty) {
        $manager = new CIBlockProperty();
        $manager->Add([
            "IBLOCK_ID" => $faqId,
            "CODE" => "RELATED_SERVICES",
            "NAME" => "Связанные услуги",
            "ACTIVE" => "Y",
            "PROPERTY_TYPE" => "E",
            "LINK_IBLOCK_ID" => $servicesId,
            "MULTIPLE" => "Y",
            "IS_REQUIRED" => "N",
            "SORT" => 100,
        ]);
    }
    foreach (["custom-drawing", "price-and-delivery"] as $faqCode) {
        $question = CIBlockElement::GetList([], ["IBLOCK_ID" => $faqId, "CODE" => $faqCode], false, false, ["ID"])->Fetch();
        if ($question) {
            $elementManager->SetPropertyValuesEx((int) $question["ID"], $faqId, ["RELATED_SERVICES" => [$serviceIds["custom-optics"]]]);
        }
    }

    echo "Услуги и примеры работ готовы", PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ": " . $error->getMessage() . PHP_EOL);
    exit(1);
}
