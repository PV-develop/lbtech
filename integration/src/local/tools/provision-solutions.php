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

    function solutionIblock(string $code, string $name, string $detailUrl): int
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
            "LIST_PAGE_URL" => "/solutions/",
            "SECTION_PAGE_URL" => "",
            "DETAIL_PAGE_URL" => $detailUrl,
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать $code: " . $manager->LAST_ERROR);
        }
        $manager->SetPermission($id, [2 => "R"]);
        $manager->Update($id, ["LIST_PAGE_URL" => "/solutions/", "DETAIL_PAGE_URL" => $detailUrl]);
        return (int) $id;
    }

    function solutionProperty(int $iblockId, string $code, string $name, string $type = "S", array $extra = []): void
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

    function solutionImage(string $filename, string $alt): array
    {
        $path = $_SERVER["DOCUMENT_ROOT"] . "/local/templates/lbtech/images/" . $filename;
        if (!is_file($path)) {
            throw new RuntimeException("Изображение не найдено: $filename");
        }
        $picture = CFile::MakeFileArray($path);
        $picture["description"] = $alt;
        return $picture;
    }

    $catalogId = lbtechIblockId("catalog");
    $solutionsId = solutionIblock("solutions", "Решения", "/solutions/#ELEMENT_CODE#/");
    foreach ([
        ["HERO_TITLE", "Заголовок решения"],
        ["HERO_TEXT", "Описание решения"],
        ["HERO_IMAGE", "Изображение решения", "F"],
        ["TASKS", "Типовые задачи", "S", ["MULTIPLE" => "Y", "WITH_DESCRIPTION" => "Y"]],
        ["RELATED_SECTIONS", "Разделы каталога", "G", ["LINK_IBLOCK_ID" => $catalogId, "MULTIPLE" => "Y"]],
        ["APPLICATION_TEXT", "Как оборудование решает задачу"],
    ] as $property) {
        solutionProperty($solutionsId, ...$property);
    }
    $casesId = solutionIblock("solution_cases", "Кейсы решений", "/solutions/");
    solutionProperty($casesId, "SOLUTION", "Решение", "E", ["LINK_IBLOCK_ID" => $solutionsId]);
    solutionProperty($casesId, "META", "Метаданные кейса");
    solutionProperty($casesId, "TASK", "Задача");
    solutionProperty($casesId, "SOLUTION_TEXT", "Что поставили");
    solutionProperty($casesId, "RESULT", "Результат");
    solutionProperty($casesId, "IMAGE", "Изображение", "F");

    $sectionIds = [];
    foreach (["optical-components", "optomechanics", "fiber-optics", "scientific-systems", "micro-nano-optics", "optical-systems"] as $code) {
        $section = CIBlockSection::GetList([], ["IBLOCK_ID" => $catalogId, "CODE" => $code], false, ["ID"])->Fetch();
        if (!$section) {
            throw new RuntimeException("Раздел не найден: $code");
        }
        $sectionIds[$code] = (int) $section["ID"];
    }
    $solutions = [
        [
            "CODE" => "quantum-optics",
            "NAME" => "Квантовые технологии",
            "SORT" => 100,
            "HERO_TITLE" => "Оборудование для квантовых исследований",
            "HERO_TEXT" => "Компоненты и узлы для интерферометрии, источников одиночных фотонов и прецизионных квантовых схем.",
            "HERO_IMAGE" => "solution-quantum-lab.jpg",
            "TASKS" => [
                ["DESCRIPTION" => "Источники одиночных фотонов", "VALUE" => "Нелинейные кристаллы, фильтры и детекторы"],
                ["DESCRIPTION" => "Интерферометрия", "VALUE" => "Делители, зеркала и стабильная оптомеханика"],
                ["DESCRIPTION" => "Квантовая связь", "VALUE" => "Поляризационные компоненты и волоконные узлы"],
                ["DESCRIPTION" => "Квантовые измерения", "VALUE" => "Фотодетектирование и прецизионная юстировка"],
            ],
            "SECTIONS" => ["optical-components", "optomechanics", "fiber-optics", "scientific-systems"],
            "APPLICATION_TEXT" => "<p>Квантовые эксперименты предъявляют высокие требования к стабильности положения, спектральным характеристикам и совместимости оптических компонентов. Единые механические стандарты уменьшают количество переходных решений и упрощают перенастройку схемы.</p><p>При подборе учитываются рабочая длина волны, поляризация, размер пучка, потери и требования к детектированию. Инженер проверяет не только отдельные позиции, но и их совместную работу в установке.</p>",
        ],
        [
            "CODE" => "micro-nano-optics",
            "NAME" => "Микро- и нанооптика",
            "SORT" => 200,
            "HERO_TITLE" => "Оборудование для микро- и нанооптики",
            "HERO_TEXT" => "Микролинзы, дифракционные элементы и метаповерхности для компактных оптических схем.",
            "HERO_IMAGE" => "solution-glass-nano.webp",
            "TASKS" => [["DESCRIPTION" => "Микро- и нанооптика", "VALUE" => "Микролинзы, дифракционные элементы и метаповерхности"]],
            "SECTIONS" => ["micro-nano-optics", "optical-components"],
            "APPLICATION_TEXT" => "",
        ],
        [
            "CODE" => "optical-systems",
            "NAME" => "Прецизионная лазерная обработка",
            "SORT" => 300,
            "HERO_TITLE" => "Оборудование для прецизионной лазерной обработки",
            "HERO_TEXT" => "Фокусировка, управление пучком и контроль обработки для лазерных установок.",
            "HERO_IMAGE" => "solution-glass-laser.webp",
            "TASKS" => [["DESCRIPTION" => "Лазерная обработка", "VALUE" => "Фокусировка, управление пучком и контроль обработки"]],
            "SECTIONS" => ["optical-systems", "optical-components"],
            "APPLICATION_TEXT" => "",
        ],
        [
            "CODE" => "fiber-optics",
            "NAME" => "Оптоволоконная связь",
            "SORT" => 400,
            "HERO_TITLE" => "Оборудование для оптоволоконной связи",
            "HERO_TEXT" => "Волоконные компоненты, усиление и анализ сигнала для оптоволоконных линий.",
            "HERO_IMAGE" => "solution-glass-fiber.webp",
            "TASKS" => [["DESCRIPTION" => "Оптоволоконная связь", "VALUE" => "Волоконные компоненты, усиление и анализ сигнала"]],
            "SECTIONS" => ["fiber-optics"],
            "APPLICATION_TEXT" => "",
        ],
        [
            "CODE" => "scientific-systems",
            "NAME" => "Образование и учебные лаборатории",
            "SORT" => 500,
            "HERO_TITLE" => "Оборудование для учебных лабораторий",
            "HERO_TEXT" => "Учебные комплекты и оснащение лабораторий для повторяемых практических занятий.",
            "HERO_IMAGE" => "solution-glass-education.webp",
            "TASKS" => [["DESCRIPTION" => "Образование", "VALUE" => "Учебные комплекты и оснащение лабораторий"]],
            "SECTIONS" => ["scientific-systems", "optical-components"],
            "APPLICATION_TEXT" => "",
        ],
    ];
    $elementManager = new CIBlockElement();
    $solutionIds = [];
    foreach ($solutions as $item) {
        $existing = CIBlockElement::GetList([], ["IBLOCK_ID" => $solutionsId, "CODE" => $item["CODE"]], false, false, ["ID"])->Fetch();
        $relatedIds = array_values(array_intersect_key($sectionIds, array_flip($item["SECTIONS"])));
        $fields = [
            "IBLOCK_ID" => $solutionsId,
            "CODE" => $item["CODE"],
            "NAME" => $item["NAME"],
            "ACTIVE" => "Y",
            "SORT" => $item["SORT"],
            "PREVIEW_TEXT_TYPE" => "text",
            "PREVIEW_TEXT" => $item["HERO_TEXT"],
            "DETAIL_TEXT_TYPE" => "html",
            "DETAIL_TEXT" => $item["APPLICATION_TEXT"],
            "PROPERTY_VALUES" => [
                "HERO_TITLE" => $item["HERO_TITLE"],
                "HERO_TEXT" => $item["HERO_TEXT"],
                "HERO_IMAGE" => solutionImage($item["HERO_IMAGE"], $item["HERO_TITLE"]),
                "TASKS" => $item["TASKS"],
                "RELATED_SECTIONS" => $relatedIds,
            ],
        ];
        if ($existing) {
            $result = $elementManager->Update((int) $existing["ID"], $fields);
            $id = $result ? (int) $existing["ID"] : 0;
        } else {
            $id = $elementManager->Add($fields);
        }
        if (!$id) {
            throw new RuntimeException("Не удалось сохранить решение {$item["CODE"]}: " . $elementManager->LAST_ERROR);
        }
        $solutionIds[$item["CODE"]] = $id;
    }

    $cases = [
        ["CODE" => "quantum-interferometry", "SOLUTION" => "quantum-optics", "NAME" => "Сборка интерферометрической схемы", "META" => "Проект · Интерферометрия", "TASK" => "Обеспечить стабильную геометрию и возможность точной перенастройки.", "SOLUTION_TEXT" => "Оптомеханику, делители, зеркала и поляризационные компоненты.", "RESULT" => "Модульная схема с совместимыми стандартами крепления.", "IMAGE" => "series-ts.jpg"],
        ["CODE" => "quantum-detection", "SOLUTION" => "quantum-optics", "NAME" => "Подбор детектирования", "META" => "Проект · Детектирование", "TASK" => "Согласовать рабочий диапазон и оптическую схему.", "SOLUTION_TEXT" => "Фильтры, фокусирующую оптику и компоненты детектирования.", "RESULT" => "Согласованная спецификация с контролем совместимости.", "IMAGE" => "catalog-scientific-systems.jpg"],
        ["CODE" => "research-laboratory", "SOLUTION" => "", "NAME" => "Оптическая схема для исследовательской лаборатории", "META" => "Кейс · Лаборатория", "TASK" => "Собрать устойчивую схему с возможностью перенастройки.", "SOLUTION_TEXT" => "Cage-компоненты, держатели и оптические элементы.", "RESULT" => "Модульная установка с единым стандартом крепления.", "IMAGE" => "hero-optical-bench.jpg"],
        ["CODE" => "education-practicum", "SOLUTION" => "", "NAME" => "Оснащение учебного практикума", "META" => "Кейс · Практикум", "TASK" => "Подготовить повторяемые рабочие места для студентов.", "SOLUTION_TEXT" => "Типовые комплекты оптики и оптомеханики.", "RESULT" => "Единая спецификация и простое обслуживание.", "IMAGE" => "catalog-optomechanics.jpg"],
        ["CODE" => "import-replacement", "SOLUTION" => "", "NAME" => "Подбор замены импортной позиции", "META" => "Кейс · Аналог", "TASK" => "Сохранить посадочные размеры и рабочий диапазон.", "SOLUTION_TEXT" => "Сопоставление параметров и совместимых серий.", "RESULT" => "Аналог с отмеченными отличиями для согласования.", "IMAGE" => "catalog-optical-components.jpg"],
    ];
    foreach ($cases as $item) {
        $existing = CIBlockElement::GetList([], ["IBLOCK_ID" => $casesId, "CODE" => $item["CODE"]], false, false, ["ID"])->Fetch();
        $fields = [
            "IBLOCK_ID" => $casesId,
            "CODE" => $item["CODE"],
            "NAME" => $item["NAME"],
            "ACTIVE" => "Y",
            "SORT" => 100,
            "PROPERTY_VALUES" => [
                "SOLUTION" => $item["SOLUTION"] !== "" ? $solutionIds[$item["SOLUTION"]] : null,
                "META" => $item["META"],
                "TASK" => $item["TASK"],
                "SOLUTION_TEXT" => $item["SOLUTION_TEXT"],
                "RESULT" => $item["RESULT"],
                "IMAGE" => solutionImage($item["IMAGE"], $item["NAME"]),
            ],
        ];
        if ($existing) {
            $result = $elementManager->Update((int) $existing["ID"], $fields);
            $id = $result ? (int) $existing["ID"] : 0;
        } else {
            $id = $elementManager->Add($fields);
        }
        if (!$id) {
            throw new RuntimeException("Не удалось сохранить кейс {$item["CODE"]}: " . $elementManager->LAST_ERROR);
        }
    }

    echo "Решения и кейсы готовы", PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ": " . $error->getMessage() . PHP_EOL);
    exit(1);
}
