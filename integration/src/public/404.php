<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
CHTTP::SetStatus("404 Not Found");
@define("ERROR_404", "Y");
$APPLICATION->SetPageProperty("robots", "noindex, nofollow");
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-404");
$APPLICATION->SetTitle("Страница не найдена");
$APPLICATION->AddChainItem("Страница не найдена", "");
$lbtechNotFoundHasHeader = defined("LBTEX_HEADER_INCLUDED");
if (!$lbtechNotFoundHasHeader) {
    require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
}
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Такой страницы нет</h1></div><p>Возможно, адрес изменился. Найдите товар по артикулу или перейдите в один из популярных разделов.</p></section>

    <section class="catalog-search container" aria-label="Поиск по артикулу"><form class="catalog-search-form" action="/search/" role="search"><input type="search" name="q" placeholder="Артикул, Thorlabs, параметр или название" aria-label="Поиск по каталогу" required><button class="button button-primary" type="submit">Найти товар</button></form></section>

    <section class="internal-section container" aria-labelledby="popular-title"><div class="section-heading"><div><h2 id="popular-title">Популярные направления</h2></div></div><?php $GLOBALS["lbtechNotFoundSectionsFilter"] = ["CODE" => ["optical-components", "optomechanics", "scientific-systems", "fiber-optics", "motion-control", "photodetection", "laboratory-tools"]]; ?>
<?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "home-directions", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("catalog"),
    "TOP_DEPTH" => 1,
    "SECTION_FIELDS" => ["ID", "NAME", "CODE", "SORT", "PICTURE"],
    "SECTION_USER_FIELDS" => ["UF_SHOW_HOME", "UF_HOME_FEATURED", "UF_HOME_SORT", "UF_HOME_IMAGE", "UF_ICON"],
    "FILTER_NAME" => "lbtechNotFoundSectionsFilter",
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
    "SHOW_ALL_LINK" => "N",
]); ?></section>

    <section class="buyers-section container" aria-labelledby="contact-title"><div class="buyers-main"><h2 id="contact-title">Нужна конкретная позиция?</h2></div><div class="buyers-action"><p>Инженер поможет найти товар, подобрать аналог или оценить изготовление.</p><a class="button button-dark" href="/not-found-product/">Связаться с инженером <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div></section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
