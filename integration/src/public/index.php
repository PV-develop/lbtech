<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";

$APPLICATION->SetTitle("ЛБТЭК — оптика и оптомеханика для точных задач");
$APPLICATION->SetPageProperty("description", "ЛБТЭК — оптика, оптомеханика и инженерные решения для лабораторий");
$APPLICATION->SetPageProperty("body_class", "page-home");
?>
<section class="hero container" aria-labelledby="hero-title">
      <div class="hero-left">
        <div class="hero-info">
          <h1 id="hero-title">Оптика и оптомеханика для точных задач</h1>
          <div class="hero-intro-row">
            <p class="hero-description">Компоненты, узлы и инженерные решения для научных исследований, разработок и производства.</p>
            <a class="button button-dark hero-catalog" href="/catalog/">В каталог <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a>
          </div>
        </div>
        <nav class="hero-chips" aria-label="Быстрые сценарии">
          <a href="/catalog/">
            <span class="chip-visual"><img src="<?= SITE_TEMPLATE_PATH ?>/images/filter-fan.png" alt="" width="384" height="269"></span>
            <span class="chip-content"><strong>Подобрать компонент</strong><span>Перейти в каталог</span></span>
            <span class="chip-action card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
          </a>
          <a href="/#services">
            <span class="chip-visual"><img src="<?= SITE_TEMPLATE_PATH ?>/images/custom-prism.png" alt="" width="384" height="269"></span>
            <span class="chip-content"><strong>Заказать изготовление</strong><span>Оптика по чертежу</span></span>
            <span class="chip-action card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
          </a>
          <a href="/#services">
            <span class="chip-visual"><img src="<?= SITE_TEMPLATE_PATH ?>/images/laboratory-set.png" alt="" width="384" height="269"></span>
            <span class="chip-content"><strong>Оснастить лабораторию</strong><span>Комплексные решения</span></span>
            <span class="chip-action card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
          </a>
        </nav>
      </div>

      <div class="hero-side">
        <?php if (($lbtechIblockId = lbtechIblockId("home_banners")) > 0): ?>
<?php $APPLICATION->IncludeComponent("bitrix:news.list", "home-hero", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => $lbtechIblockId,
    "NEWS_COUNT" => 4,
    "SORT_BY1" => "SORT",
    "SORT_ORDER1" => "ASC",
    "SORT_BY2" => "ID",
    "SORT_ORDER2" => "ASC",
    "FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE", "ACTIVE_FROM"],
    "PROPERTY_CODE" => ["LINK","LINK_TEXT"],
    "DETAIL_URL" => "/#knowledge",
    "CHECK_DATES" => "Y",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "N",
    "CACHE_GROUPS" => "N",
    "SET_TITLE" => "N",
    "SET_BROWSER_TITLE" => "N",
    "SET_META_KEYWORDS" => "N",
    "SET_META_DESCRIPTION" => "N",
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
    "DISPLAY_DATE" => "N",
    "DISPLAY_NAME" => "Y",
    "DISPLAY_PICTURE" => "Y",
    "DISPLAY_PREVIEW_TEXT" => "Y",
    "DISPLAY_PANEL" => "Y",
    "HIDE_LINK_WHEN_NO_DETAIL" => "Y",
    "STRICT_SECTION_CHECK" => "N",
    "ACTIVE_DATE_FORMAT" => "d.m.Y",
]); ?>
<?php endif; ?>
      </div>
    </section>

    <section class="catalog-section container" id="catalog" aria-labelledby="catalog-title">
      <div class="section-heading">
        <div>
          <h2 id="catalog-title"><?= lbtechCatalogStats()["sections"] ?> <?= lbtechPlural(lbtechCatalogStats()["sections"], "направление", "направления", "направлений") ?> каталога</h2>
        </div>
        <p><?= lbtechCatalogStats()["elements"] ?> <?= lbtechPlural(lbtechCatalogStats()["elements"], "позиция", "позиции", "позиций") ?> для лабораторий,<br> исследований и производства</p>
      </div>

      <?php if (($lbtechIblockId = lbtechIblockId("catalog")) > 0): ?>
<?php $lbtechHomeSectionsFilter = ["UF_SHOW_HOME" => 1]; ?>
<?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "home-directions", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => $lbtechIblockId,
    "SECTION_ID" => 0,
    "SECTION_CODE" => "",
    "TOP_DEPTH" => 1,
    "SECTION_FIELDS" => ["ID", "NAME", "CODE", "SORT", "PICTURE"],
    "SECTION_USER_FIELDS" => ["UF_SHOW_HOME", "UF_HOME_FEATURED", "UF_HOME_SORT", "UF_HOME_IMAGE", "UF_ICON"],
    "FILTER_NAME" => "lbtechHomeSectionsFilter",
    "SECTION_URL" => "/catalog/#SECTION_CODE#/",
    "COUNT_ELEMENTS" => "N",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "Y",
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "ADD_SECTIONS_CHAIN" => "N",
    "SHOW_PARENT_NAME" => "N",
    "HIDE_SECTION_NAME" => "N",
]); ?>
<?php endif; ?>
    </section>

    <section class="stats-section stats-focus container" aria-labelledby="stats-focus-title">
      <div class="stats-heading">
        <h2 id="stats-focus-title">Оптика и фотоника для точных задач</h2>
      </div>
      <div class="stats-grid">
        <div class="stat-item">
          <strong><?= lbtechCatalogStats()["elements"] ?></strong>
          <p>позиций в структуре каталога</p>
        </div>
        <div class="stat-item">
          <strong>8</strong>
          <p>лет с основания в 2018 году</p>
        </div>
        <div class="stat-item">
          <strong>200+</strong>
          <p>университетов и институтов</p>
        </div>
      </div>
    </section>

    <section class="series-section container" id="series" aria-labelledby="series-title">
      <div class="section-heading">
        <div>
          <h2 id="series-title">Популярные позиции</h2>
        </div>
        <div class="series-heading-actions">
          <a class="section-link" href="/catalog/">В каталог <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a>
          <div class="series-slider-controls" aria-label="Управление слайдером популярных позиций">
            <button class="hero-slider-button" type="button" data-series-direction="previous" aria-label="Предыдущие позиции" aria-controls="series-grid" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg></button>
            <button class="hero-slider-button" type="button" data-series-direction="next" aria-label="Следующие позиции" aria-controls="series-grid"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></button>
          </div>
        </div>
      </div>

      <?php if (($lbtechIblockId = lbtechIblockId("catalog")) > 0): ?>
<?php $lbtechPopularFilter = ["PROPERTY_SHOW_ON_HOME_VALUE" => "Y"]; ?>
<?php $APPLICATION->IncludeComponent("bitrix:catalog.section", "home-popular", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => $lbtechIblockId,
    "SECTION_ID" => 0,
    "FILTER_NAME" => "lbtechPopularFilter",
    "SHOW_ALL_WO_SECTION" => "Y",
    "INCLUDE_SUBSECTIONS" => "Y",
    "PAGE_ELEMENT_COUNT" => 6,
    "ELEMENT_SORT_FIELD" => "PROPERTY_HOME_SORT",
    "ELEMENT_SORT_ORDER" => "asc",
    "ELEMENT_SORT_FIELD2" => "ID",
    "ELEMENT_SORT_ORDER2" => "asc",
    "PROPERTY_CODE" => ["AVAILABILITY"],
    "DETAIL_URL" => "/catalog/#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
    "BASKET_URL" => "/#request",
    "PRICE_CODE" => [],
    "USE_PRICE_COUNT" => "N",
    "SHOW_PRODUCTS_WITH_PRICE" => "N",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "Y",
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "SET_TITLE" => "N",
    "SET_BROWSER_TITLE" => "N",
    "SET_META_KEYWORDS" => "N",
    "SET_META_DESCRIPTION" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
]); ?>
<?php endif; ?>
    </section>

    <section class="tools-section container" id="calculators" aria-labelledby="tools-title">
      <div class="section-heading">
        <div>
          <h2 id="tools-title">Инструменты инженера</h2>
        </div>
      </div>

      <div class="tools-grid">
        <a class="tool-card" href="/#calculators">
          <img class="tool-symbol" src="<?= SITE_TEMPLATE_PATH ?>/images/calculator-wavelength.png" alt="" width="320" height="240">
          <strong>Калькулятор длины волны</strong>
          <span class="tool-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
        </a>
        <a class="tool-card" href="/#calculators">
          <img class="tool-symbol" src="<?= SITE_TEMPLATE_PATH ?>/images/calculator-incidence.png" alt="" width="320" height="240">
          <strong>Расчёт угла падения</strong>
          <span class="tool-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
        </a>
        <a class="tool-card" href="/#calculators">
          <img class="tool-symbol" src="<?= SITE_TEMPLATE_PATH ?>/images/calculator-depth.png" alt="" width="320" height="240">
          <strong>Глубина резкости</strong>
          <span class="tool-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
        </a>
        <a class="tool-card tool-all" href="/#calculators">
          <span class="tool-symbol tool-symbol-all"><svg viewBox="0 0 32 16" aria-hidden="true"><path d="M1 8h22M17 2l7 6-7 6"/></svg></span>
          <strong>Все калькуляторы</strong>
          <span class="tool-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
        </a>
      </div>
    </section>

    <section class="services-section container" id="services" aria-labelledby="services-title" hidden>
      <div class="services-copy">
        <h2 id="services-title">От компонента до готовой системы</h2>
        <p>Изготовление оптики на заказ, сборка и юстировка схем, оснащение лабораторий «под ключ».</p>
        <a class="button button-dark" href="/#request">Рассчитать по чертежу <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a>
      </div>

      <figure class="services-photo">
        <img src="<?= SITE_TEMPLATE_PATH ?>/images/hero-optical-bench.jpg" alt="Лабораторная оптическая установка на оптическом столе" width="1920" height="1294" loading="lazy">
      </figure>
    </section>

    <section class="buyers-section container" id="buyers" aria-labelledby="buyers-title">
      <div class="buyers-main">
        <h2 id="buyers-title">Закупки для организаций и участие в тендерах</h2>
      </div>
      <div class="buyers-action">
        <span class="buyers-tag">B2B / 223-ФЗ / 44-ФЗ</span>
        <p>Счёт, электронный документооборот и комплект документов для закупки.</p>
        <a class="button button-dark" href="/#request">Запросить КП <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a>
      </div>
    </section>

    <section class="solutions-section container" id="solutions" aria-labelledby="solutions-title">
      <div class="section-heading">
        <div>
          <h2 id="solutions-title">Решения для ваших задач</h2>
        </div>
        <a class="section-link" href="/solutions/">Все решения <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a>
      </div>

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

    <section class="knowledge-section container" id="knowledge" aria-labelledby="knowledge-title">
      <div class="section-heading">
        <div>
          <h2 id="knowledge-title">Новости и публикации</h2>
        </div>
        <a class="section-link" href="/knowledge/">Все материалы <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a>
      </div>

      <?php if (($lbtechIblockId = lbtechIblockId("publications")) > 0): ?>
<?php $APPLICATION->IncludeComponent("bitrix:news.list", "home-articles", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => $lbtechIblockId,
    "NEWS_COUNT" => 3,
    "SORT_BY1" => "SORT",
    "SORT_ORDER1" => "ASC",
    "SORT_BY2" => "ID",
    "SORT_ORDER2" => "ASC",
    "FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE", "ACTIVE_FROM"],
    "PROPERTY_CODE" => ["FORMAT","READ_TIME"],
    "DETAIL_URL" => "/knowledge/#ELEMENT_CODE#/",
    "CHECK_DATES" => "Y",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "N",
    "CACHE_GROUPS" => "N",
    "SET_TITLE" => "N",
    "SET_BROWSER_TITLE" => "N",
    "SET_META_KEYWORDS" => "N",
    "SET_META_DESCRIPTION" => "N",
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
    "DISPLAY_DATE" => "N",
    "DISPLAY_NAME" => "Y",
    "DISPLAY_PICTURE" => "Y",
    "DISPLAY_PREVIEW_TEXT" => "Y",
    "DISPLAY_PANEL" => "Y",
    "HIDE_LINK_WHEN_NO_DETAIL" => "Y",
    "STRICT_SECTION_CHECK" => "N",
    "ACTIVE_DATE_FORMAT" => "d.m.Y",
]); ?>
<?php endif; ?>
    </section>

    <section class="faq-section container" id="faq" aria-labelledby="faq-title">
      <div class="faq-intro">
        <h2 id="faq-title">Вопросы и ответы</h2>
        <p>Ответы на частые вопросы о заказе, сроках и подборе аналогов.</p>
        <div class="faq-actions">
          <a class="section-link" href="/#faq">Все вопросы <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a>
          <a class="button button-dark" href="/#request">Задать вопрос</a>
        </div>
      </div>

      <?php if (($lbtechIblockId = lbtechIblockId("faq")) > 0): ?>
<?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => $lbtechIblockId,
    "NEWS_COUNT" => 5,
    "SORT_BY1" => "SORT",
    "SORT_ORDER1" => "ASC",
    "SORT_BY2" => "ID",
    "SORT_ORDER2" => "ASC",
    "FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE", "ACTIVE_FROM"],
    "PROPERTY_CODE" => [],
    "DETAIL_URL" => "/#knowledge",
    "CHECK_DATES" => "Y",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "N",
    "CACHE_GROUPS" => "N",
    "SET_TITLE" => "N",
    "SET_BROWSER_TITLE" => "N",
    "SET_META_KEYWORDS" => "N",
    "SET_META_DESCRIPTION" => "N",
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
    "DISPLAY_DATE" => "N",
    "DISPLAY_NAME" => "Y",
    "DISPLAY_PICTURE" => "Y",
    "DISPLAY_PREVIEW_TEXT" => "Y",
    "DISPLAY_PANEL" => "Y",
    "HIDE_LINK_WHEN_NO_DETAIL" => "Y",
    "STRICT_SECTION_CHECK" => "N",
    "ACTIVE_DATE_FORMAT" => "d.m.Y",
]); ?>
<?php endif; ?>
    </section>

    <section class="about-section container" id="about" aria-labelledby="about-title">
      <figure class="about-photo">
        <img src="<?= SITE_TEMPLATE_PATH ?>/images/series-rails.jpg" alt="Оптические компоненты LBTEK: фильтры и оптика" width="1200" height="1200" loading="lazy">
      </figure>
      <div class="about-copy">
        <h2 id="about-title">Высокоточное оборудование для точных задач</h2>
        <p>Поставляем оптические и оптомеханические компоненты, приборы и оборудование для научных лабораторий, инженерных центров и производственных предприятий.</p>
        <a class="section-link" href="/#about">О компании <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a>
      </div>
    </section>

    <section class="request-section container" id="request" aria-labelledby="request-title">
      <div class="request-copy">
        <h2 id="request-title">Рассчитаем вашу спецификацию</h2>
        <p>Прикрепите файл .xls или .pdf — мы поможем с подбором и подготовим предложение.</p>
        <div class="request-steps">
          <div><span>01</span><p>Ответит менеджер или инженер</p></div>
          <div><span>02</span><p>Цена и срок — в счёте или КП</p></div>
        </div>
      </div>

      <form class="request-form" id="request-form" action="/local/ajax/request.php" method="post" enctype="multipart/form-data"><input type="hidden" name="source" value="/"><input type="hidden" name="request_type" value="specification"><input type="text" name="company" tabindex="-1" autocomplete="off" hidden>
        <label class="upload-zone" id="upload-zone" for="spec-file">
          <input id="spec-file" name="spec_file" type="file" accept=".xls,.xlsx,.pdf">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/></svg>
          <span><strong id="upload-title">Перетащите файл или выберите на компьютере</strong><span id="file-name">.xls / .xlsx / .pdf</span></span>
        </label>

        <div class="form-fields">
          <label><input type="text" name="name" autocomplete="name" required placeholder=" "><span>Ваше имя</span></label>
          <label><input type="text" name="contact" autocomplete="email" required placeholder=" "><span>Телефон или почта</span></label>
        </div>

        <label class="consent-field"><input type="checkbox" name="consent" required><span>Согласен на обработку персональных данных</span></label>
        <button class="button button-primary" type="submit">Отправить спецификацию <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></button>
        <p class="form-feedback" id="form-feedback" aria-live="polite"></p>
      </form>
    </section>
<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
