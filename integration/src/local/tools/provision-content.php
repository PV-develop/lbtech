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

    $typeCode = "lbtech";
    $type = CIBlockType::GetList(["SORT" => "ASC"], ["ID" => $typeCode])->Fetch();
    if (!$type) {
        $typeManager = new CIBlockType();
        $result = $typeManager->Add([
            "ID" => $typeCode,
            "SECTIONS" => "Y",
            "IN_RSS" => "N",
            "SORT" => 100,
            "LANG" => [
                "ru" => [
                    "NAME" => "ЛБТЭК: контент",
                    "SECTION_NAME" => "Разделы",
                    "ELEMENT_NAME" => "Элементы",
                ],
            ],
        ]);
        if (!$result) {
            throw new RuntimeException("Не удалось создать тип инфоблоков lbtech");
        }
        echo "Тип инфоблоков lbtech создан", PHP_EOL;
    }

    function ensurePublicRead(int $iblockId): void
    {
        $manager = new CIBlock();
        $manager->SetPermission($iblockId, [2 => "R"]);
    }

    function ensureIblock(string $code, string $name): int
    {
        $existing = Bitrix\Iblock\IblockTable::getList([
            "select" => ["ID"],
            "filter" => ["IBLOCK_TYPE_ID" => "lbtech", "CODE" => $code],
            "order" => ["ID" => "ASC"],
        ])->fetch();
        if ($existing) {
            $id = (int) $existing["ID"];
            ensurePublicRead($id);
            echo "Инфоблок $code уже существует", PHP_EOL;
            return $id;
        }

        $manager = new CIBlock();
        $id = $manager->Add([
            "IBLOCK_TYPE_ID" => "lbtech",
            "LID" => ["s1"],
            "CODE" => $code,
            "NAME" => $name,
            "ACTIVE" => "Y",
            "SORT" => 100,
            "LIST_PAGE_URL" => "/",
            "SECTION_PAGE_URL" => "/#knowledge",
            "DETAIL_PAGE_URL" => "/#knowledge",
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать инфоблок $code: " . $manager->LAST_ERROR);
        }
        ensurePublicRead((int) $id);
        echo "Инфоблок $code создан", PHP_EOL;
        return (int) $id;
    }

    function ensureProperty(int $iblockId, string $code, string $name, string $type = "S", array $values = [], array $extra = []): void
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
            "LIST_TYPE" => $type === "L" ? "L" : null,
            "IS_REQUIRED" => "N",
            "MULTIPLE" => "N",
            "SORT" => 100,
        ], $extra));
        if (!$id) {
            throw new RuntimeException("Не удалось создать свойство $code: " . $manager->LAST_ERROR);
        }

        $sort = 100;
        $enumManager = new CIBlockPropertyEnum();
        foreach ($values as $value) {
            $result = $enumManager->Add([
                "PROPERTY_ID" => $id,
                "VALUE" => $value,
                "SORT" => $sort,
            ]);
            if (!$result) {
                throw new RuntimeException("Не удалось создать значение $value свойства $code");
            }
            $sort += 100;
        }
    }

    function normalizePropertyValues(int $iblockId, array $values): array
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

    function seedElements(int $iblockId, array $items): void
    {
        $imageDirectory = $_SERVER["DOCUMENT_ROOT"] . "/local/templates/lbtech/images/";
        $manager = new CIBlockElement();

        foreach ($items as $item) {
            $existing = CIBlockElement::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => $item["CODE"]], false, false, ["ID"])->Fetch();
            if ($existing) {
                continue;
            }

            $fields = [
                "IBLOCK_ID" => $iblockId,
                "CODE" => $item["CODE"],
                "NAME" => $item["NAME"],
                "ACTIVE" => "Y",
                "SORT" => $item["SORT"],
                "PREVIEW_TEXT_TYPE" => "text",
                "PREVIEW_TEXT" => $item["PREVIEW_TEXT"] ?? "",
                "PROPERTY_VALUES" => normalizePropertyValues($iblockId, $item["PROPERTIES"] ?? []),
            ];

            if (!empty($item["IMAGE"])) {
                $path = $imageDirectory . $item["IMAGE"];
                if (!is_file($path)) {
                    throw new RuntimeException("Изображение не найдено: " . $item["IMAGE"]);
                }
                $picture = CFile::MakeFileArray($path);
                $picture["description"] = $item["ALT"] ?? $item["NAME"];
                $fields["PREVIEW_PICTURE"] = $picture;
            }

            $id = $manager->Add($fields);
            if (!$id) {
                throw new RuntimeException("Не удалось создать элемент " . $item["CODE"] . ": " . $manager->LAST_ERROR);
            }
            echo "  + ", $item["NAME"], PHP_EOL;
        }
    }

    $bannersId = ensureIblock("home_banners", "Главная: баннеры");
    ensureProperty($bannersId, "LINK", "Ссылка");
    ensureProperty($bannersId, "LINK_TEXT", "Текст ссылки");
    seedElements($bannersId, [
        ["CODE" => "optics-for-precision", "NAME" => "Оптика для точных задач", "PREVIEW_TEXT" => "Компоненты · системы · инженерная поддержка", "SORT" => 100, "IMAGE" => "hero-stock-lab-equipment.jpg", "ALT" => "Инженер работает с лабораторным оборудованием"],
        ["CODE" => "optical-components", "NAME" => "Оптические компоненты", "PREVIEW_TEXT" => "Точная работа с оптическими и электронными системами", "SORT" => 200, "IMAGE" => "hero-stock-optics-inspection.jpg", "ALT" => "Специалист осматривает электронную плату под микроскопом"],
        ["CODE" => "custom-manufacturing", "NAME" => "Изготовление по чертежу", "PREVIEW_TEXT" => "Точная обработка и производство компонентов", "SORT" => 300, "IMAGE" => "hero-stock-laser-lab.jpg", "ALT" => "Лазерная установка для обработки деталей"],
        ["CODE" => "laboratory-equipment", "NAME" => "Оснащение лабораторий", "PREVIEW_TEXT" => "Оборудование для исследований и производства", "SORT" => 400, "IMAGE" => "hero-stock-microscope.jpg", "ALT" => "Лабораторный микроскоп для точных исследований"],
    ]);

    $publicationsId = ensureIblock("publications", "Публикации");
    $publicationsManager = new CIBlock();
    $publicationsManager->Update($publicationsId, [
        "LIST_PAGE_URL" => "/knowledge/",
        "SECTION_PAGE_URL" => "/knowledge/rubric/#SECTION_CODE#/",
        "DETAIL_PAGE_URL" => "/knowledge/#ELEMENT_CODE#/",
    ]);
    ensureProperty($publicationsId, "FORMAT", "Формат материала", "L", ["Гайд", "Статья", "Новость"]);
    ensureProperty($publicationsId, "READ_TIME", "Время чтения");
    ensureProperty($publicationsId, "TOPIC", "Тема материала");
    ensureProperty($publicationsId, "LEAD_FIRST", "Вводный шаг: сначала");
    ensureProperty($publicationsId, "LEAD_SECOND", "Вводный шаг: затем");
    $catalogId = lbtechIblockId("catalog");
    if ($catalogId <= 0) {
        throw new RuntimeException("Торговый каталог не найден");
    }
    ensureProperty($publicationsId, "RELATED_SERIES", "Связанные серии", "E", [], ["LINK_IBLOCK_ID" => $catalogId, "MULTIPLE" => "Y"]);
    ensureProperty($publicationsId, "RELATED_SECTIONS", "Связанные разделы каталога", "G", [], ["LINK_IBLOCK_ID" => $catalogId, "MULTIPLE" => "Y"]);
    seedElements($publicationsId, [
        ["CODE" => "kak-vybrat-linzu", "NAME" => "Как выбрать линзу", "PREVIEW_TEXT" => "Ключевые параметры, покрытия и фокусное расстояние.", "SORT" => 100, "IMAGE" => "catalog-optical-components.jpg", "ALT" => "Оптическая линза в прецизионном держателе", "PROPERTIES" => ["FORMAT" => "Гайд", "READ_TIME" => "8 минут"]],
        ["CODE" => "kak-vybrat-zerkalo", "NAME" => "Как выбрать зеркало", "PREVIEW_TEXT" => "Покрытия, форма и точность отражающей поверхности.", "SORT" => 200, "IMAGE" => "hero-optical-bench.jpg", "ALT" => "Оптическая лабораторная установка с системой зеркал", "PROPERTIES" => ["FORMAT" => "Гайд", "READ_TIME" => "5 минут"]],
        ["CODE" => "kak-vybrat-svetofiltr", "NAME" => "Как выбрать светофильтр", "PREVIEW_TEXT" => "Типы фильтров и их применение для разных оптических задач.", "SORT" => 300, "IMAGE" => "filter-fan.png", "ALT" => "Веер оптических светофильтров", "PROPERTIES" => ["FORMAT" => "Гайд", "READ_TIME" => "5 минут"]],
    ]);

    $sectionManager = new CIBlockSection();
    $section = Bitrix\Iblock\SectionTable::getList([
        "select" => ["ID"],
        "filter" => ["IBLOCK_ID" => $publicationsId, "CODE" => "guides"],
    ])->fetch();
    $guidesId = $section ? (int) $section["ID"] : $sectionManager->Add([
        "IBLOCK_ID" => $publicationsId,
        "CODE" => "guides",
        "NAME" => "Инструкции",
        "ACTIVE" => "Y",
        "SORT" => 100,
    ]);
    if (!$guidesId) {
        throw new RuntimeException("Не удалось создать рубрику публикаций");
    }

    $lensArticle = CIBlockElement::GetList([], ["IBLOCK_ID" => $publicationsId, "CODE" => "kak-vybrat-linzu"], false, false, ["ID"])->Fetch();
    $elementManager = new CIBlockElement();
    if ($lensArticle) {
        $result = $elementManager->Update((int) $lensArticle["ID"], [
            "IBLOCK_SECTION_ID" => $guidesId,
            "DETAIL_TEXT_TYPE" => "html",
            "DETAIL_TEXT" => '<section id="article-task"><h2>1. Определите исходную задачу</h2><p>Для фокусировки коллимированного пучка, формирования изображения и коллимации требуются разные параметры. Запишите рабочую длину волны или диапазон, диаметр пучка, желаемый размер фокального пятна и расстояния в установке.</p><p>Если линза входит в готовую схему, заранее зафиксируйте доступное место и стандарт крепления. Это поможет исключить модели с подходящей оптикой, но неподходящей механикой.</p><figure><img src="/local/templates/lbtech/images/hero-optical-bench.jpg" alt="Лабораторная оптическая схема с линзами и держателями" width="1200" height="800" loading="lazy"><figcaption>До выбора модели важно определить положение линзы и ограничения оптической схемы.</figcaption></figure></section><section id="article-size"><h2>2. Подберите диаметр и фокусное расстояние</h2><p>Диаметр линзы должен перекрывать рабочий пучок с запасом на юстировку. Слишком малый диаметр обрезает пучок, а избыточно большой усложняет размещение и крепление.</p><p>Фокусное расстояние определяет положение фокуса и масштаб изображения. Вместе с диаметром оно задаёт относительное отверстие и влияет на размер пятна и глубину фокуса.</p><div class="task-table-wrap" tabindex="0" role="region" aria-label="Связь параметров линзы"><table class="task-table"><thead><tr><th>Параметр</th><th>Что определяет</th><th>Что проверить</th></tr></thead><tbody><tr><th scope="row">Диаметр</th><td>Допустимый размер пучка</td><td>Запас на юстировку и крепление</td></tr><tr><th scope="row">Фокусное расстояние</th><td>Положение фокуса и масштаб</td><td>Расстояния в установке</td></tr><tr><th scope="row">f/#</th><th>Апертуру и размер пятна</th><td>Аберрации и допустимые допуски</td></tr></tbody></table></div></section><section id="article-material"><h2>3. Выберите материал и покрытие</h2><p>Материал должен пропускать рабочий диапазон. N-BK7 часто применяется в видимом и ближнем ИК-диапазоне, кварц — при работе в ультрафиолете, а CaF₂ и ZnSe — в специальных спектральных областях.</p><p>Покрытие уменьшает отражение в заданном диапазоне. Не выбирайте его только по названию: проверьте кривую отражения, рабочий угол падения и возможные дополнительные длины волн в схеме.</p></section><section id="article-mount"><h2>4. Проверьте посадку и крепление</h2><p>Посадочный диаметр и толщина линзы должны соответствовать оправе. Учитывайте способ фиксации, допустимое зажимное усилие и необходимость регулировок.</p><p>Для модульной схемы удобно выбирать линзу и держатель в рамках одного стандарта. Если нужной модели нет, передайте инженеру диаметр, фокусное расстояние, материал и покрытие.</p></section>',
        ]);
        if (!$result) {
            throw new RuntimeException("Не удалось обновить статью о линзах: " . $elementManager->LAST_ERROR);
        }
        $elementManager->SetPropertyValuesEx((int) $lensArticle["ID"], $publicationsId, [
            "TOPIC" => "lenses",
            "LEAD_FIRST" => "Начните с рабочей длины волны, размера пучка и требуемого фокуса.",
            "LEAD_SECOND" => "Выберите диаметр, фокусное расстояние, материал и покрытие — именно эти параметры определяют совместимость линзы со схемой.",
        ]);
    }
    foreach (["kak-vybrat-zerkalo", "kak-vybrat-svetofiltr"] as $code) {
        $article = CIBlockElement::GetList([], ["IBLOCK_ID" => $publicationsId, "CODE" => $code], false, false, ["ID"])->Fetch();
        if ($article) {
            $elementManager->Update((int) $article["ID"], ["IBLOCK_SECTION_ID" => $guidesId]);
            $elementManager->SetPropertyValuesEx((int) $article["ID"], $publicationsId, ["TOPIC" => "optics"]);
        }
    }
    $publicationItems = CIBlockElement::GetList([], ["IBLOCK_ID" => $publicationsId], false, false, ["ID"]);
    while ($publicationItem = $publicationItems->Fetch()) {
        CIBlockElement::UpdateSearch((int) $publicationItem["ID"], true);
    }

    $publication = CIBlockElement::GetList([], ["IBLOCK_ID" => $publicationsId, "CODE" => "kak-vybrat-linzu"], false, false, ["ID"])->Fetch();
    $relatedSeriesIds = [];
    foreach (["lls-pl", "lls-pl-ht"] as $seriesCode) {
        $series = CIBlockElement::GetList([], ["IBLOCK_ID" => $catalogId, "CODE" => $seriesCode], false, false, ["ID"])->Fetch();
        if ($series) {
            $relatedSeriesIds[] = (int) $series["ID"];
        }
    }
    if ($publication && $relatedSeriesIds) {
        $elementManager = new CIBlockElement();
        $elementManager->SetPropertyValuesEx((int) $publication["ID"], $publicationsId, ["RELATED_SERIES" => $relatedSeriesIds]);
    }

    $catalogSectionIds = [];
    foreach (["optical-components", "lenses", "plano-convex-lenses", "scientific-systems"] as $sectionCode) {
        $catalogSection = CIBlockSection::GetList([], ["IBLOCK_ID" => $catalogId, "CODE" => $sectionCode], false, ["ID"])->Fetch();
        if ($catalogSection) {
            $catalogSectionIds[$sectionCode] = (int) $catalogSection["ID"];
        }
    }
    foreach ([
        "kak-vybrat-linzu" => ["optical-components", "lenses", "plano-convex-lenses"],
        "kak-vybrat-zerkalo" => ["optical-components"],
        "kak-vybrat-svetofiltr" => ["optical-components"],
    ] as $articleCode => $sectionCodes) {
        $article = CIBlockElement::GetList([], ["IBLOCK_ID" => $publicationsId, "CODE" => $articleCode], false, false, ["ID"])->Fetch();
        $sectionIds = array_values(array_intersect_key($catalogSectionIds, array_flip($sectionCodes)));
        if ($article && $sectionIds) {
            $elementManager->SetPropertyValuesEx((int) $article["ID"], $publicationsId, ["RELATED_SECTIONS" => $sectionIds]);
        }
    }

    $faqId = ensureIblock("faq", "FAQ");
    ensureProperty($faqId, "RELATED_SERIES", "Связанные серии", "E", [], ["LINK_IBLOCK_ID" => $catalogId, "MULTIPLE" => "Y"]);
    ensureProperty($faqId, "RELATED_PUBLICATIONS", "Связанные публикации", "E", [], ["LINK_IBLOCK_ID" => $publicationsId, "MULTIPLE" => "Y"]);
    ensureProperty($faqId, "RELATED_SECTIONS", "Связанные разделы каталога", "G", [], ["LINK_IBLOCK_ID" => $catalogId, "MULTIPLE" => "Y"]);
    seedElements($faqId, [
        ["CODE" => "price-and-delivery", "NAME" => "Как запросить цену и срок поставки?", "PREVIEW_TEXT" => "Добавьте позиции в корзину и отправьте заявку; менеджер подготовит счёт или КП.", "SORT" => 100],
        ["CODE" => "tenders", "NAME" => "Можно ли купить по 223-ФЗ или 44-ФЗ?", "PREVIEW_TEXT" => "Да, подготовим документы и ответим на вопросы по закупке.", "SORT" => 200],
        ["CODE" => "thorlabs-analog", "NAME" => "Поможете найти аналог Thorlabs?", "PREVIEW_TEXT" => "Укажите артикул в поиске или отправьте спецификацию инженеру.", "SORT" => 300],
        ["CODE" => "custom-drawing", "NAME" => "Можно заказать изготовление по чертежу?", "PREVIEW_TEXT" => "Да, приложите чертёж или схему к запросу для предварительной оценки.", "SORT" => 400],
        ["CODE" => "specification-file", "NAME" => "Как отправить спецификацию на несколько позиций?", "PREVIEW_TEXT" => "Загрузите файл .xls или .pdf в форму заявки.", "SORT" => 500],
    ]);

    if ($lensArticle) {
        foreach (["thorlabs-analog", "custom-drawing"] as $faqCode) {
            $question = CIBlockElement::GetList([], ["IBLOCK_ID" => $faqId, "CODE" => $faqCode], false, false, ["ID"])->Fetch();
            if ($question) {
                $elementManager->SetPropertyValuesEx((int) $question["ID"], $faqId, ["RELATED_PUBLICATIONS" => [(int) $lensArticle["ID"]]]);
            }
        }
    }

    $faqSectionIds = array_values($catalogSectionIds);
    if ($faqSectionIds) {
        foreach (["price-and-delivery", "thorlabs-analog"] as $faqCode) {
            $question = CIBlockElement::GetList([], ["IBLOCK_ID" => $faqId, "CODE" => $faqCode], false, false, ["ID"])->Fetch();
            if ($question) {
                $elementManager->SetPropertyValuesEx((int) $question["ID"], $faqId, ["RELATED_SECTIONS" => $faqSectionIds]);
            }
        }
    }

    $faqSeriesIds = [];
    foreach (["cage-30", "lls-pl", "lls-pl-ht"] as $seriesCode) {
        $series = CIBlockElement::GetList([], ["IBLOCK_ID" => $catalogId, "CODE" => $seriesCode], false, false, ["ID"])->Fetch();
        if ($series) {
            $faqSeriesIds[] = (int) $series["ID"];
        }
    }
    if ($faqSeriesIds) {
        $elementManager = new CIBlockElement();
        foreach (["price-and-delivery", "thorlabs-analog"] as $faqCode) {
            $question = CIBlockElement::GetList([], ["IBLOCK_ID" => $faqId, "CODE" => $faqCode], false, false, ["ID"])->Fetch();
            if ($question) {
                $elementManager->SetPropertyValuesEx((int) $question["ID"], $faqId, ["RELATED_SERIES" => $faqSeriesIds]);
            }
        }
    }

    echo "Контентные инфоблоки готовы", PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ": " . $error->getMessage() . PHP_EOL);
    exit(1);
}
