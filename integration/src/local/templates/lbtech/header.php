<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
define("LBTEX_HEADER_INCLUDED", true);

use Bitrix\Main\Page\Asset;

$asset = Asset::getInstance();
$asset->addString('<link rel="preconnect" href="https://fonts.googleapis.com">');
$asset->addString('<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>');
$asset->addString('<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&amp;display=swap" rel="stylesheet">');
$asset->addCss(SITE_TEMPLATE_PATH . "/css/main.css?v=56");
$asset->addString('<script defer src="' . SITE_TEMPLATE_PATH . '/js/main.js?v=21"></script>');
if ($APPLICATION->GetPageProperty("use_internal_assets") === "Y") {
    $asset->addCss(SITE_TEMPLATE_PATH . "/css/internal.css?v=188");
    $asset->addString('<script defer src="' . SITE_TEMPLATE_PATH . '/js/internal.js?v=54"></script>');
}
$asset->addString('<script>window.lbtechSessid = "' . bitrix_sessid() . '";</script>');
?>
<!DOCTYPE html>
<html lang="<?= LANGUAGE_ID ?>">
<head>
    <meta charset="<?= LANG_CHARSET ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FFFFFF">
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <?php $APPLICATION->ShowHead(); ?>
</head>
<body class="<?php $APPLICATION->ShowProperty("body_class"); ?>">
<?php $APPLICATION->ShowPanel(); ?>
<header class="site-header">
    <div class="topline">
      <div class="topline-inner container">
        <?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/supplier.php", "EDIT_TEMPLATE" => ""], false); ?>
        <div class="topline-contacts">
          <a href="tel:+74951366368"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/phone.php", "EDIT_TEMPLATE" => ""], false); ?></a>
          <a href="mailto:info@lbtek.shop"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/email.php", "EDIT_TEMPLATE" => ""], false); ?></a>
        </div>
      </div>
    </div>

    <div class="nav-shell container">
      <button class="button button-primary catalog-toggle" type="button" aria-expanded="false" aria-label="Открыть каталог" aria-controls="catalog-panel">
        <img class="catalog-icon" src="<?= SITE_TEMPLATE_PATH ?>/images/category-2.svg" alt="" width="24" height="24">
        <span class="faq-icon catalog-close-icon" aria-hidden="true" hidden></span>
        <span class="catalog-label">Каталог</span>
      </button>

      <div class="brand-cluster" aria-label="Партнёры">
        <a class="brand" href="/" aria-label="LLS — на главную">
          <img src="<?= SITE_TEMPLATE_PATH ?>/images/lls-logo.svg" alt="LLS" width="301" height="100">
        </a>
        <span class="brand-divider" aria-hidden="true"></span>
        <img class="partner-brand" src="<?= SITE_TEMPLATE_PATH ?>/images/lbtech-red.svg" alt="ЛБТЭК" width="303" height="73">
      </div>

      <nav class="main-nav" id="main-nav" aria-label="Основная навигация">
        <form class="nav-search" action="/search/" role="search">
          <button class="nav-search-toggle" type="button" aria-label="Открыть поиск" aria-expanded="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 4 4"/></svg>
          </button>
          <input id="header-search-input" type="search" name="q" aria-label="Поиск по каталогу" aria-controls="search-results" aria-autocomplete="list" placeholder="Артикул или название" tabindex="-1" autocomplete="off">
          <button class="search-clear" type="button" aria-label="Очистить поиск"><span class="faq-icon search-clear-icon" aria-hidden="true"></span></button>
        </form>
        <div class="search-results" id="search-results" hidden>
          <div class="search-result-terms" aria-label="Популярные параметры поиска">
            <span>оптика</span><span>лазер</span><span>линза</span><span>зеркало</span><span>держатель</span>
          </div>
          <div class="search-result-items" role="listbox" aria-label="Позиции каталога"></div>
          <div class="search-result-categories">
            <h3 class="search-result-caption">Разделы каталога</h3>
            <a href="/catalog/optical-components/"><img src="<?= SITE_TEMPLATE_PATH ?>/images/catalog-optical-components.jpg" alt="" width="64" height="64"><strong>Оптические компоненты</strong><span aria-hidden="true">›</span></a>
            <a href="/catalog/scientific-systems/"><img src="<?= SITE_TEMPLATE_PATH ?>/images/catalog-scientific-systems.jpg" alt="" width="64" height="64"><strong>Научные системы и комплекты</strong><span aria-hidden="true">›</span></a>
            <a href="/catalog/optomechanics/"><img src="<?= SITE_TEMPLATE_PATH ?>/images/catalog-optomechanics.jpg" alt="" width="64" height="64"><strong>Оптомеханика</strong><span aria-hidden="true">›</span></a>
          </div>
        </div>

        <?php $APPLICATION->IncludeComponent("bitrix:search.title", "lbtech", [
    "SHOW_INPUT" => "N",
    "INPUT_ID" => "header-search-input",
    "CONTAINER_ID" => "search-results",
    "PAGE" => "/search/",
    "NUM_CATEGORIES" => 1,
    "TOP_COUNT" => 5,
    "ORDER" => "rank",
    "USE_LANGUAGE_GUESS" => "Y",
    "CHECK_DATES" => "Y",
    "CATEGORY_0_TITLE" => "Каталог",
    "CATEGORY_0" => ["iblock_lbtech"],
    "SHOW_OTHERS" => "N",
]); ?>
<?php $lbtechHeaderMenu = new CMenu("top"); $lbtechHeaderMenu->Init("/", false, ""); ?>
<div class="nav-links">
<?php foreach ($lbtechHeaderMenu->arMenu as $item): ?>
    <a href="<?= $item[1] ?>"><?= $item[0] ?></a>
<?php endforeach; ?>
</div>

        <a class="menu-consultation button button-secondary" href="/consultation/">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 13v-2a9 9 0 0 1 18 0v2"/><path d="M5 13H4a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h3v-6H5Zm14 0h1a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-3v-6h2Z"/><path d="M17 20c-.8 1.3-2.2 2-5 2"/></svg>
          <span>Консультация инженера</span>
        </a>

        <button class="nav-return-toggle" type="button" aria-label="Вернуть основное меню">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </nav>

      <div class="header-actions">
        <a class="button button-secondary engineer-link" href="/consultation/">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 13v-2a9 9 0 0 1 18 0v2"/><path d="M5 13H4a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h3v-6H5Zm14 0h1a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-3v-6h2Z"/><path d="M17 20c-.8 1.3-2.2 2-5 2"/></svg>
          <span>Консультация инженера</span>
        </a>

        <?php $APPLICATION->IncludeComponent("bitrix:sale.basket.basket.line", "header", ["PATH_TO_BASKET" => "/cart/", "HIDE_ON_BASKET_PAGES" => "N", "SHOW_NUM_PRODUCTS" => "Y", "SHOW_PRICE" => "N", "SHOW_TOTAL_PRICE" => "N", "CACHE_TYPE" => "N"]); ?>

        <button class="mobile-search-toggle" type="button" aria-label="Открыть поиск" aria-expanded="false">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 4 4"/></svg>
        </button>

        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Открыть меню">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </div>
    </div>

    <div class="catalog-panel container" id="catalog-panel" hidden>
      <div class="catalog-panel-heading">
        <span>Каталог оборудования</span>
        <?= lbtechCatalogStats()["sections"] ?> <?= lbtechPlural(lbtechCatalogStats()["sections"], "направление", "направления", "направлений") ?>
        <span><?= lbtechCatalogStats()["elements"] ?> <?= lbtechPlural(lbtechCatalogStats()["elements"], "позиция", "позиции", "позиций") ?></span>
        <a class="catalog-panel-all" href="/catalog/">Все направления <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a>
      </div>
      <?php if (($lbtechIblockId = lbtechIblockId("catalog")) > 0): ?>
<?php $lbtechHomeSectionsFilter = []; ?>
<?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "header-panel", [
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
    </div>
  </header>

<main id="top">
