<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$APPLICATION->SetPageProperty("body_class", "page-inner page-catalog-root");
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title"><?php $APPLICATION->ShowTitle(false); ?></h1><span class="page-count"><?= lbtechCatalogStats()["elements"] ?> <?= lbtechPlural(lbtechCatalogStats()["elements"], "позиция", "позиции", "позиций") ?></span></div><p><?= lbtechCatalogStats()["sections"] ?> <?= lbtechPlural(lbtechCatalogStats()["sections"], "направление", "направления", "направлений") ?> для лабораторий, исследований и производства. Выберите раздел или найдите позицию по артикулу и параметрам.</p></section>

    <section class="catalog-search container" aria-label="Поиск по каталогу"><form class="catalog-search-form" action="/search/" role="search"><input type="search" name="q" placeholder="Свой артикул, Thorlabs, параметр или название" aria-label="Поиск по каталогу"><button class="button button-primary" type="submit">Найти</button></form><div class="catalog-search-examples"><span>LA1131</span><span>линза 25,4 мм f100</span><span>зеркало 1064 нм</span><span>Cage 30 мм</span></div></section>

    <section class="catalog-section container" id="catalog" aria-labelledby="catalog-title">
      <div class="section-heading">
        <div>
          <h2 id="catalog-title"><?= lbtechCatalogStats()["sections"] ?> <?= lbtechPlural(lbtechCatalogStats()["sections"], "направление", "направления", "направлений") ?> каталога</h2>
        </div>
        <p><?= lbtechCatalogStats()["elements"] ?> <?= lbtechPlural(lbtechCatalogStats()["elements"], "позиция", "позиции", "позиций") ?> для лабораторий,<br> исследований и производства</p>
      </div>

      <?php $lbtechHomeSectionsFilter = ["UF_SHOW_HOME" => 1]; ?>
<?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "home-directions", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("catalog"),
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
    </section>

    <section class="internal-section container" aria-labelledby="solutions-title"><div class="section-heading"><div><h2 id="solutions-title">Подбор по задаче</h2></div><a class="section-link" href="/solutions/">Все решения <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div><?php $GLOBALS["lbtechSolutionsFilter"] = ["UF_IS_SOLUTION" => 1]; ?>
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
]); ?></section>

    <section class="buyers-section container" aria-labelledby="catalog-custom-title"><div class="buyers-main"><h2 id="catalog-custom-title">Не нашли — изготовим</h2></div><div class="buyers-action"><p>Подберём аналог или изготовим оптику по вашему чертежу и параметрам.</p><a class="button button-dark" href="/not-found-product/">Прислать чертёж <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div></section>

    <section class="internal-section container series-description" aria-labelledby="about-catalog-title"><div class="section-heading"><div><h2 id="about-catalog-title">О каталоге</h2></div></div><p>Поставляем оптические и оптомеханические компоненты LBTEK и сопутствующее оборудование для научных и производственных задач. Ассортимент включает стандартные позиции со склада и компоненты с поставкой под заказ.</p><p>Для нестандартных требований инженер помогает подобрать аналог или подготовить задание на изготовление. Стоимость и срок менеджер подтверждает в счёте или коммерческом предложении.</p></section>

    <section class="faq-section container internal-section" aria-labelledby="catalog-faq-title"><div class="faq-intro"><h2 id="catalog-faq-title">Вопросы и ответы</h2><p>О наличии, аналогах и документах.</p><div class="faq-actions"><a class="button button-dark" href="/consultation/">Задать вопрос</a></div></div><?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("faq"),
    "NEWS_COUNT" => 5,
    "SORT_BY1" => "SORT",
    "SORT_ORDER1" => "ASC",
    "SORT_BY2" => "ID",
    "SORT_ORDER2" => "ASC",
    "FIELD_CODE" => ["NAME", "PREVIEW_TEXT"],
    "DETAIL_URL" => "/knowledge/",
    "SET_TITLE" => "N",
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
    "DISPLAY_DATE" => "N",
    "CHECK_DATES" => "Y",
], $component); ?></section>
