<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title"><?php $APPLICATION->ShowTitle(false); ?></h1><span class="page-count"><?= lbtechSectionElementCount(lbtechCurrentSectionId($arResult)) ?> <?= lbtechPlural(lbtechSectionElementCount(lbtechCurrentSectionId($arResult)), "позиция", "позиции", "позиций") ?></span></div><p>Плосковыпуклые, асферические, ахроматические и другие линзы для фокусировки, формирования изображения и коллимации излучения.</p></section>

    <section class="internal-section container" aria-labelledby="subcategories-title"><div class="section-heading"><div><h2 id="subcategories-title">Подкатегории</h2></div></div><?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "secondary", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("catalog"),
    "SECTION_ID" => lbtechCurrentSectionId($arResult),
    "TOP_DEPTH" => 1,
    "SECTION_FIELDS" => ["ID", "NAME", "CODE", "SORT"],
    "SECTION_USER_FIELDS" => ["UF_ICON"],

    "COUNT_ELEMENTS" => "N",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "Y",
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "ADD_SECTIONS_CHAIN" => "N",
    "SHOW_PARENT_NAME" => "N",
    "HIDE_SECTION_NAME" => "N",
    "SHOW_ALL_LINK" => "N",
    "ALL_URL" => "/catalog/",
    "ALL_LABEL" => "Все направления",
], $component); ?></section>

    <section class="internal-section container" aria-labelledby="series-title"><div class="section-heading"><div><h2 id="series-title">Серии категории</h2></div></div>
      <div class="parameter-filters filter-chips" aria-label="Фильтр по материалу">
        <div class="filter-chip" data-filter-chip data-filter-key="material" data-filter-name="Материал">
          <button class="filter-chip-toggle" type="button" aria-expanded="false" aria-controls="series-chip-material"><span class="filter-chip-label">Материал</span><svg class="filter-chip-chevron" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5"/></svg></button>
          <button class="filter-chip-clear" type="button" aria-label="Сбросить фильтр по материалу" hidden></button>
          <div class="filter-chip-dropdown" id="series-chip-material" hidden>
            <label class="filter-chip-option"><input type="checkbox" value="bk7" data-label="N-BK7"><span>N-BK7</span></label>
            <label class="filter-chip-option"><input type="checkbox" value="quartz" data-label="Кварц"><span>Кварц</span></label>
            <label class="filter-chip-option"><input type="checkbox" value="caf2" data-label="CaF₂"><span>CaF₂</span></label>
          </div>
        </div>
      </div>
      <p class="filter-result-meta" id="series-filter-meta" aria-live="polite">Показано серий: <?= lbtechSectionElementCount(lbtechCurrentSectionId($arResult)) ?></p>
      <?php $APPLICATION->IncludeComponent("bitrix:catalog.section", "home-popular", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("catalog"),
    "SECTION_ID" => lbtechCurrentSectionId($arResult),
    "INCLUDE_SUBSECTIONS" => "Y",
    "FILTER_NAME" => "lbtechSectionSeriesFilter",
    "PROPERTY_CODE" => ["AVAILABILITY", "MATERIAL"],
    "PAGE_ELEMENT_COUNT" => 100,
    "SORT_BY1" => "SORT",
    "SORT_ORDER1" => "ASC",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "Y",
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
    "GRID_ID" => "",
    "GRID_CLASS" => "series-grid-static",
    "ARIA_LABEL" => "Серии категории",
    "SLIDER" => "N",
]); ?>
      <div class="filter-empty" id="series-filter-empty" hidden><h3>В этой группе пока нет серий</h3><p>Выберите другой материал или запросите подбор у инженера.</p></div>
    </section>

    <section class="internal-section container" aria-labelledby="comparison-title"><div class="section-heading"><div><h2 id="comparison-title">Какой тип линзы выбрать</h2><p class="section-heading-note">Начните с задачи — сравните подходящие типы и их ограничения до выбора модели.</p></div><a class="section-link" href="/#knowledge">Гайд по выбору <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div>
      <div class="type-routes">
        <div class="type-routes-head" aria-hidden="true"><span>Ваша задача</span><span>Подходящий тип</span><span>Что учесть</span></div>
        <a class="type-route" href="/catalog/optical-components/lenses/plano-convex-lenses/">
          <span class="type-route-task">Сфокусировать коллимированный пучок</span>
          <span class="type-route-type"><span class="type-route-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><g class="type-route-lens"><path d="M20 12v24"/><path d="M20 12c6 5 6 19 0 24"/></g><g class="type-route-beam"><path d="M6 18h12M6 30h12"/><path d="M25 18l13 6M25 30l13-6"/><circle cx="40" cy="24" r="2.4" fill="currentColor" stroke="none"/></g></svg></span><span class="type-route-name"><strong>Плосковыпуклая линза</strong><small>48 позиций</small></span></span>
          <span class="type-route-limit">Сферическая аберрация при малых f/#</span>
          <span class="card-arrow" aria-hidden="true"><svg viewBox="0 0 14 14"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
        </a>
        <a class="type-route" href="/catalog/optical-components/lenses/plano-convex-lenses/">
          <span class="type-route-task">Сфокусировать компактно и с меньшими аберрациями</span>
          <span class="type-route-type"><span class="type-route-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><g class="type-route-lens"><path d="M21 12c-6 5-6 19 0 24"/><path d="M25 12c6 5 6 19 0 24"/></g><g class="type-route-beam"><path d="M6 18h10M6 30h10"/><path d="M28 18l11 6M28 30l11-6"/><circle cx="40" cy="24" r="2.4" fill="currentColor" stroke="none"/></g></svg></span><span class="type-route-name"><strong>Асферическая линза</strong><small>32 позиции</small></span></span>
          <span class="type-route-limit">Требует более точной юстировки</span>
          <span class="card-arrow" aria-hidden="true"><svg viewBox="0 0 14 14"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
        </a>
        <a class="type-route" href="/catalog/optical-components/lenses/plano-convex-lenses/">
          <span class="type-route-task">Работать в широком спектральном диапазоне</span>
          <span class="type-route-type"><span class="type-route-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><g class="type-route-lens"><path d="M19 12c6 5 6 19 0 24"/><path d="M24 12c-4.5 5-4.5 19 0 24"/><path d="M24 12c6 5 6 19 0 24"/></g><g class="type-route-beam"><path d="M6 18h10M6 30h10"/><path d="M28 18l11 6M28 30l11-6"/><circle cx="40" cy="24" r="2.4" fill="currentColor" stroke="none"/></g></svg></span><span class="type-route-name"><strong>Ахроматическая линза</strong><small>26 позиций</small></span></span>
          <span class="type-route-limit">Сложнее конструкция и подбор диапазона</span>
          <span class="card-arrow" aria-hidden="true"><svg viewBox="0 0 14 14"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
        </a>
        <a class="type-route" href="/catalog/optical-components/lenses/plano-convex-lenses/">
          <span class="type-route-task">Сформировать линию в одной плоскости</span>
          <span class="type-route-type"><span class="type-route-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><g class="type-route-lens"><rect x="17" y="12" width="11" height="24" rx="5.5"/></g><g class="type-route-beam"><path d="M6 18h9M6 30h9"/><path d="M29 18l10 3M29 30l10-3"/><path d="M41 20v8"/></g></svg></span><span class="type-route-name"><strong>Цилиндрическая линза</strong><small>18 позиций</small></span></span>
          <span class="type-route-limit">Не фокусирует в обеих плоскостях одновременно</span>
          <span class="card-arrow" aria-hidden="true"><svg viewBox="0 0 14 14"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
        </a>
      </div>
    </section>

    <section class="internal-section container series-description" aria-labelledby="description-title"><div class="section-heading"><div><h2 id="description-title">Описание категории</h2></div></div><p>При выборе линзы учитывают рабочую длину волны, диаметр, фокусное расстояние, материал и покрытие. Эти параметры определяют эффективность фокусировки и совместимость с оптической схемой.</p><table class="specs-table"><tbody><tr><th scope="row">Диапазон диаметров</th><td>5–100 мм</td></tr><tr><th scope="row">Материалы</th><td>N-BK7, кварц, CaF₂, ZnSe</td></tr><tr><th scope="row">Покрытия</th><td>UV, VIS, NIR и широкополосные</td></tr></tbody></table></section>

    <?php $relatedTitle = "Статьи и гайд"; include __DIR__ . "/related-publications.php"; ?>

    <?php $relatedDescription = "О параметрах и выборе линз."; include __DIR__ . "/related-faq.php"; ?>

    <section class="buyers-section container" aria-labelledby="category-request-title"><div class="buyers-main"><h2 id="category-request-title">Не нашли нужный параметр?</h2></div><div class="buyers-action"><p>Изготовим линзу по вашему чертежу или подберём ближайший аналог.</p><a class="button button-dark" href="/not-found-product/">Рассчитать заказную оптику <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div></section>
