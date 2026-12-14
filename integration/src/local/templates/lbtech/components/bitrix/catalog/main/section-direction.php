<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>

    <section class="page-hero container" aria-labelledby="page-title">
      <div class="page-title-row"><h1 id="page-title"><?php $APPLICATION->ShowTitle(false); ?></h1><span class="page-count"><?= lbtechSectionElementCount(lbtechCurrentSectionId($arResult)) ?> <?= lbtechPlural(lbtechSectionElementCount(lbtechCurrentSectionId($arResult)), "позиция", "позиции", "позиций") ?></span></div>
      <p>Держатели, Cage-системы, оптические рельсы, приводы и крепёж для точной сборки лабораторных установок. Компоненты подходят для научных исследований, юстировки оптических схем и оснащения производственных рабочих мест.</p>
    </section>

    <section class="internal-section container" aria-labelledby="categories-title"><div class="section-heading"><div><h2 id="categories-title">Категории направления</h2></div></div><?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "secondary", [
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
    "SHOW_ALL_LINK" => "Y",
    "ALL_URL" => "/catalog/",
    "ALL_LABEL" => "Все направления",
], $component); ?></section>

    <section class="internal-section container" aria-labelledby="task-title">
      <div class="task-panel">
        <div class="task-intro">
          <h2 id="task-title">Не по параметрам.<br>По вашей задаче.</h2>
          <p>Не нужно заранее разбираться в характеристиках и настраивать фильтры — начните с того, что хотите сделать.</p>
          <span class="task-intro-visual"><img src="<?= SITE_TEMPLATE_PATH ?>/images/hero-component-green.png" alt="Оптические линзы LBTEK" width="1499" height="1049" loading="lazy"></span>
        </div>
        <ol class="task-route-list">
          <li>
            <a class="task-route-item" href="/catalog/optical-components/lenses/">
              <span class="task-route-item-copy"><strong>Закрепить линзу или зеркало</strong><span>Держатели с подходящим посадочным диаметром</span></span>
              <span class="button task-route-button">Держатели оптики <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
            </a>
          </li>
          <li>
            <a class="task-route-item" href="/catalog/scientific-systems/cage-30/">
              <span class="task-route-item-copy"><strong>Собрать жёсткую оптическую схему</strong><span>Совместимые компоненты единого стандарта</span></span>
              <span class="button task-route-button">Cage-системы <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
            </a>
          </li>
          <li>
            <a class="task-route-item" href="/catalog/optical-components/lenses/">
              <span class="task-route-item-copy"><strong>Точно отъюстировать положение</strong><span>Приводы с нужным ходом и разрешением</span></span>
              <span class="button task-route-button">Микрометрические приводы <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
            </a>
          </li>
          <li>
            <a class="task-route-item" href="/catalog/optical-components/lenses/">
              <span class="task-route-item-copy"><strong>Выровнять компоненты по высоте</strong><span>Рельсы, постаменты и крепёж</span></span>
              <span class="button task-route-button">Рельсы и постаменты <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
            </a>
          </li>
        </ol>
      </div>
    </section>

    <section class="internal-section container" aria-labelledby="materials-title">
      <div class="section-heading"><div><h2 id="materials-title">Материалы и совместимость</h2></div></div>
      <div class="material-split">
        <a class="material-card" href="/catalog/optical-components/lenses/">
          <span class="material-card-head"><strong>Анодированный алюминий</strong><span>Основной материал корпусов</span></span>
          <span class="card-arrow" aria-hidden="true"><svg viewBox="0 0 14 14"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
          <span class="material-card-meta"><span class="material-card-label">Применение</span><strong class="material-card-value">Держатели и рельсы</strong></span>
        </a>
        <a class="material-card" href="/catalog/optical-components/lenses/">
          <span class="material-card-head"><strong>Нержавеющая сталь</strong><span>Материал стабильных узлов</span></span>
          <span class="card-arrow" aria-hidden="true"><svg viewBox="0 0 14 14"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
          <span class="material-card-meta"><span class="material-card-label">Применение</span><strong class="material-card-value">Узлы и приводы</strong></span>
        </a>
        <a class="material-card" href="/catalog/optical-components/lenses/">
          <span class="material-card-head"><strong>Cage-системы</strong><span>Единые стандарты сборки оптических схем</span></span>
          <span class="card-arrow" aria-hidden="true"><svg viewBox="0 0 14 14"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
          <span class="material-card-meta"><span class="material-card-label">Стандарты</span><strong class="material-card-value">16 / 30 / 60 мм</strong></span>
        </a>
        <a class="material-card" href="/catalog/optical-components/lenses/">
          <span class="material-card-head"><strong>Резьбовые стандарты</strong><span>Совместимость оптических компонентов</span></span>
          <span class="card-arrow" aria-hidden="true"><svg viewBox="0 0 14 14"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
          <span class="material-card-meta"><span class="material-card-label">Резьбы</span><strong class="material-card-value">SM1 / SM2</strong></span>
        </a>
      </div>
    </section>

    <section class="internal-section container" id="popular" aria-labelledby="popular-title">
      <div class="section-heading"><div><h2 id="popular-title">Популярные серии</h2></div><div class="series-heading-actions"><div class="series-slider-controls" aria-label="Управление слайдером популярных серий"><button class="hero-slider-button" type="button" data-series-direction="previous" aria-label="Предыдущие серии" aria-controls="series-grid" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg></button><button class="hero-slider-button" type="button" data-series-direction="next" aria-label="Следующие серии" aria-controls="series-grid"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></button></div></div></div>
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
    "GRID_ID" => "series-grid",
    "GRID_CLASS" => "",
    "ARIA_LABEL" => "Популярные серии",
    "SLIDER" => "Y",
]); ?>
    </section>

    <section class="internal-section container" aria-labelledby="applications-title">
      <div class="section-heading"><div><h2 id="applications-title">Где применяется</h2></div></div>
      <?php $GLOBALS["lbtechSolutionsFilter"] = ["UF_IS_SOLUTION" => 1]; ?>
<?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "home-solutions", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("catalog"),
    "SECTION_ID" => 0,
    "TOP_DEPTH" => 1,
    "SECTION_FIELDS" => ["ID", "NAME", "CODE", "SORT"],
    "SECTION_USER_FIELDS" => ["UF_IS_SOLUTION", "UF_SOLUTION_IMAGE", "UF_SOLUTION_SORT", "UF_ICON"],
    "FILTER_NAME" => "lbtechSolutionsFilter",
    "COUNT_ELEMENTS" => "N",
    "SORT_BY1" => "UF_SOLUTION_SORT",
    "SORT_ORDER1" => "ASC",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "Y",
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "ADD_SECTIONS_CHAIN" => "N",
    "SHOW_PARENT_NAME" => "N",
    "HIDE_SECTION_NAME" => "N",
]); ?>
    </section>

    <?php $relatedTitle = "Статьи по направлению"; include __DIR__ . "/related-publications.php"; ?>

    <?php $relatedDescription = "О совместимости, наличии и подборе оборудования."; include __DIR__ . "/related-faq.php"; ?>

    <section class="buyers-section container" aria-labelledby="catalog-request-title">
      <div class="buyers-main"><h2 id="catalog-request-title">Не нашли нужный параметр?</h2></div>
      <div class="buyers-action"><p>Подберём аналог или изготовим компонент по вашим параметрам. Приложите схему, чертёж или спецификацию.</p><a class="button button-dark" href="/not-found-product/">Рассчитать изготовление <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div>
    </section>
