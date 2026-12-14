import { copyFileSync, existsSync, mkdirSync, readFileSync, writeFileSync } from "node:fs";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

const root = dirname(dirname(fileURLToPath(import.meta.url)));
const project = dirname(root);
const template = join(root, "src", "local", "templates", "lbtech");
const source = readFileSync(join(project, "index.html"), "utf8");
const css = readFileSync(join(project, "styles.css"), "utf8");
const headerStart = source.indexOf('<header class="site-header">');
const mainStart = source.indexOf('<main id="top">');
const mainEnd = source.indexOf("</main>", mainStart);
const footerStart = source.indexOf('<footer class="site-footer');

if ([headerStart, mainStart, mainEnd, footerStart].some((position) => position < 0)) {
  throw new Error("Не удалось определить границы шаблона в index.html");
}

function transform(html) {
  return html
    .replaceAll('src="assets/', 'src="<?= SITE_TEMPLATE_PATH ?>/images/')
    .replaceAll('href="index.html"', 'href="/"')
    .replaceAll('href="catalog.html"', 'href="/catalog/"')
    .replaceAll('action="catalog.html"', 'action="/catalog/"')
    .replaceAll('href="product.html"', 'href="/#series"')
    .replaceAll('href="#', 'href="/#');
}

function replaceRequired(html, search, replacement) {
  const result = html.replace(search, replacement);
  if (result === html) {
    throw new Error(`Не найден блок для замены: ${String(search)}`);
  }
  return result;
}

function includeArea(name) {
  return `<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/${name}.php", "EDIT_TEMPLATE" => ""], false); ?>`;
}

function menu(type, templateName, title = "") {
  return `<?php $APPLICATION->IncludeComponent("bitrix:menu", "${templateName}", ["ROOT_MENU_TYPE" => "${type}", "MAX_LEVEL" => 1, "CACHE_TYPE" => "A", "MENU_CACHE_TYPE" => "A", "MENU_CACHE_TIME" => 3600, "MENU_CACHE_USE_GROUPS" => "N", "USE_EXT" => "N", "DELAY" => "N", "ALLOW_MULTI_SELECT" => "N", "TITLE" => "${title}"]); ?>`;
}

function headerMenu() {
  return `<?php $lbtechHeaderMenu = new CMenu("top"); $lbtechHeaderMenu->Init("/", false, ""); ?>
<div class="nav-links">
<?php foreach ($lbtechHeaderMenu->arMenu as $item): ?>
    <a href="<?= $item[1] ?>"><?= $item[0] ?></a>
<?php endforeach; ?>
</div>`;
}

function newsList(code, templateName, count, properties = [], detailUrl = "/#knowledge") {
  const propertyCode = JSON.stringify(properties);
  return `<?php if (($lbtechIblockId = lbtechIblockId("${code}")) > 0): ?>
<?php $APPLICATION->IncludeComponent("bitrix:news.list", "${templateName}", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => $lbtechIblockId,
    "NEWS_COUNT" => ${count},
    "SORT_BY1" => "SORT",
    "SORT_ORDER1" => "ASC",
    "SORT_BY2" => "ID",
    "SORT_ORDER2" => "ASC",
    "FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE", "ACTIVE_FROM"],
    "PROPERTY_CODE" => ${propertyCode},
    "DETAIL_URL" => "${detailUrl}",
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
<?php endif; ?>`;
}

function sectionList(templateName, homeOnly = true) {
  const filter = homeOnly ? '["UF_SHOW_HOME" => 1]' : "[]";
  return `<?php if (($lbtechIblockId = lbtechIblockId("catalog")) > 0): ?>
<?php $lbtechHomeSectionsFilter = ${filter}; ?>
<?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "${templateName}", [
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
<?php endif; ?>`;
}

function popularSeries() {
  return `<?php if (($lbtechIblockId = lbtechIblockId("catalog")) > 0): ?>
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
<?php endif; ?>`;
}

function homeSolutions() {
  return `<?php $GLOBALS["lbtechSolutionsFilter"] = ["UF_IS_SOLUTION" => 1]; ?>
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
]); ?>`;
}

function basketLine() {
  return `<?php $APPLICATION->IncludeComponent("bitrix:sale.basket.basket.line", "header", ["PATH_TO_BASKET" => "/cart/", "HIDE_ON_BASKET_PAGES" => "N", "SHOW_NUM_PRODUCTS" => "Y", "SHOW_PRICE" => "N", "SHOW_TOTAL_PRICE" => "N", "CACHE_TYPE" => "N"]); ?>`;
}

function searchTitle() {
  return `<?php $APPLICATION->IncludeComponent("bitrix:search.title", "lbtech", [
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
]); ?>`;
}

function replaceContacts(html) {
  return replaceRequired(
    replaceRequired(html, '<a href="tel:+74951366368">+7 (495) 136-63-68</a>', '<a href="tel:+74951366368">' + includeArea("phone") + '</a>'),
    '<a href="mailto:info@lbtek.shop">info@lbtek.shop</a>',
    '<a href="mailto:info@lbtek.shop">' + includeArea("email") + '</a>',
  );
}

let headerSource = replaceContacts(source.slice(headerStart, mainStart).trim());
headerSource = replaceRequired(headerSource, '<a href="#buyers">Официальный поставщик</a>', includeArea("supplier"));
headerSource = replaceRequired(headerSource, 'action="catalog.html"', 'action="/search/"');
headerSource = replaceRequired(headerSource, '<a class="menu-consultation button button-secondary" href="#request">', '<a class="menu-consultation button button-secondary" href="/consultation/">');
headerSource = replaceRequired(headerSource, '<a class="button button-secondary engineer-link" href="#request">', '<a class="button button-secondary engineer-link" href="/consultation/">');
headerSource = replaceRequired(headerSource, '<input type="search" name="q"', '<input id="header-search-input" type="search" name="q"');
headerSource = replaceRequired(headerSource, 'placeholder="Артикул или название" tabindex="-1">', 'placeholder="Артикул или название" tabindex="-1" autocomplete="off">');
headerSource = replaceRequired(headerSource, /<div class="search-result-items"[\s\S]*?<\/div>/, '<div class="search-result-items" role="listbox" aria-label="Позиции каталога"></div>');
headerSource = replaceRequired(headerSource, '<a href="catalog.html"><img src="assets/catalog-optical-components.jpg"', '<a href="/catalog/optical-components/"><img src="assets/catalog-optical-components.jpg"');
headerSource = replaceRequired(headerSource, '<a href="catalog.html"><img src="assets/catalog-scientific-systems.jpg"', '<a href="/catalog/scientific-systems/"><img src="assets/catalog-scientific-systems.jpg"');
headerSource = replaceRequired(headerSource, '<a href="catalog.html"><img src="assets/catalog-optomechanics.jpg"', '<a href="/catalog/optomechanics/"><img src="assets/catalog-optomechanics.jpg"');
headerSource = replaceRequired(headerSource, /<div class="nav-links">[\s\S]*?<\/div>/, searchTitle() + "\n" + headerMenu());
headerSource = replaceRequired(headerSource, "<strong>13 направлений</strong>", `<?= lbtechCatalogStats()["sections"] ?> <?= lbtechPlural(lbtechCatalogStats()["sections"], "направление", "направления", "направлений") ?>`);
headerSource = replaceRequired(headerSource, "<span>849 позиций</span>", `<span><?= lbtechCatalogStats()["elements"] ?> <?= lbtechPlural(lbtechCatalogStats()["elements"], "позиция", "позиции", "позиций") ?></span>`);
headerSource = replaceRequired(headerSource, /<nav class="catalog-panel-grid"[\s\S]*?<\/nav>/, sectionList("header-panel", false));
headerSource = replaceRequired(headerSource, /<a class="cart-link"[\s\S]*?<\/a>/, basketLine());

let footerSource = replaceContacts(source.slice(footerStart, source.indexOf("</footer>", footerStart) + 9).trim());
footerSource = replaceRequired(footerSource, "<p>Оптика и оптомеханика<br>для лабораторий</p>", includeArea("footer-tagline"));
footerSource = replaceRequired(footerSource, /<div class="footer-column"><strong>Каталог<\/strong>[\s\S]*?<\/div>/, menu("footer_catalog", "footer", "Каталог"));
footerSource = replaceRequired(footerSource, /<div class="footer-column"><strong>Покупателям<\/strong>[\s\S]*?<\/div>/, menu("footer_buyers", "footer", "Покупателям"));
footerSource = replaceRequired(footerSource, '<div><a href="#contacts">Реквизиты</a><a href="#contacts">Политика конфиденциальности</a><a href="#contacts">Оферта</a></div>', menu("footer_legal", "footer-legal"));
footerSource = replaceRequired(footerSource, "<span>© ЛБТЭК, 2026</span>", includeArea("copyright"));

let workAreaSource = source.slice(source.indexOf(">", mainStart) + 1, mainEnd).trim();
workAreaSource = replaceRequired(workAreaSource, /<div class="catalog-featured">[\s\S]*?(?=\s*<\/section>)/, sectionList("home-directions"));
workAreaSource = replaceRequired(workAreaSource, /<div class="series-grid"[\s\S]*?<\/div>(?=\s*<\/section>)/, popularSeries());
workAreaSource = replaceRequired(workAreaSource, /<div class="solutions-grid"[\s\S]*?<\/div>(?=\s*<\/section>)/, homeSolutions());
workAreaSource = replaceRequired(workAreaSource, '<a class="section-link" href="#solutions">Все решения', '<a class="section-link" href="/solutions/">Все решения');
workAreaSource = replaceRequired(workAreaSource, '<h2 id="catalog-title">13 направлений каталога</h2>', `<h2 id="catalog-title"><?= lbtechCatalogStats()["sections"] ?> <?= lbtechPlural(lbtechCatalogStats()["sections"], "направление", "направления", "направлений") ?> каталога</h2>`);
workAreaSource = replaceRequired(workAreaSource, "<p>849 позиций для лабораторий,<br> исследований и производства</p>", `<p><?= lbtechCatalogStats()["elements"] ?> <?= lbtechPlural(lbtechCatalogStats()["elements"], "позиция", "позиции", "позиций") ?> для лабораторий,<br> исследований и производства</p>`);
workAreaSource = replaceRequired(workAreaSource, "<strong>849</strong>", `<strong><?= lbtechCatalogStats()["elements"] ?></strong>`);
workAreaSource = replaceRequired(workAreaSource, /<div class="hero-media"[\s\S]*?(?=\s*<\/div>\s*<\/section>)/, newsList("home_banners", "home-hero", 4, ["LINK", "LINK_TEXT"]));
workAreaSource = replaceRequired(workAreaSource, /<div class="knowledge-grid">[\s\S]*?<\/div>(?=\s*<\/section>)/, newsList("publications", "home-articles", 3, ["FORMAT", "READ_TIME"], "/knowledge/#ELEMENT_CODE#/"));
workAreaSource = replaceRequired(workAreaSource, '<a class="section-link" href="#knowledge">Все материалы', '<a class="section-link" href="/knowledge/">Все материалы');
workAreaSource = replaceRequired(workAreaSource, /<div class="faq-list">[\s\S]*?<\/div>(?=\s*<\/section>)/, newsList("faq", "faq", 5));
workAreaSource = replaceRequired(workAreaSource, '<form class="request-form" id="request-form">', '<form class="request-form" id="request-form" action="/local/ajax/request.php" method="post" enctype="multipart/form-data"><input type="hidden" name="source" value="/"><input type="hidden" name="request_type" value="specification"><input type="text" name="company" tabindex="-1" autocomplete="off" hidden>');
workAreaSource = replaceRequired(workAreaSource, '<input id="spec-file" type="file"', '<input id="spec-file" name="spec_file" type="file"');

const header = transform(headerSource);
const workArea = transform(workAreaSource);
const footer = transform(footerSource);
const cssVersion = source.match(/styles\.css\?v=(\d+)/)?.[1] ?? "1";
const jsVersion = Math.max(Number(source.match(/script\.js\?v=(\d+)/)?.[1] ?? 1), 21);
const internalSource = readFileSync(join(project, "catalog-root.html"), "utf8");
const internalCssVersion = Math.max(Number(internalSource.match(/internal\.css\?v=(\d+)/)?.[1] ?? 1), 188);
const internalJsVersion = Math.max(Number(internalSource.match(/internal\.js\?v=(\d+)/)?.[1] ?? 1), 54);

for (const directory of ["css", "js", "images"]) {
  mkdirSync(join(template, directory), { recursive: true });
}
mkdirSync(join(root, "src", "public"), { recursive: true });

writeFileSync(join(template, "header.php"), `<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
define("LBTEX_HEADER_INCLUDED", true);

use Bitrix\\Main\\Page\\Asset;

$asset = Asset::getInstance();
$asset->addString('<link rel="preconnect" href="https://fonts.googleapis.com">');
$asset->addString('<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>');
$asset->addString('<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&amp;display=swap" rel="stylesheet">');
$asset->addCss(SITE_TEMPLATE_PATH . "/css/main.css?v=${cssVersion}");
$asset->addString('<script defer src="' . SITE_TEMPLATE_PATH . '/js/main.js?v=${jsVersion}"></script>');
if ($APPLICATION->GetPageProperty("use_internal_assets") === "Y") {
    $asset->addCss(SITE_TEMPLATE_PATH . "/css/internal.css?v=${internalCssVersion}");
    $asset->addString('<script defer src="' . SITE_TEMPLATE_PATH . '/js/internal.js?v=${internalJsVersion}"></script>');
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
${header}

<main id="top">
`);

writeFileSync(join(template, "footer.php"), `<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
</main>

${footer}
</body>
</html>
`);

writeFileSync(join(root, "src", "public", "index.php"), `<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";

$APPLICATION->SetTitle("ЛБТЭК — оптика и оптомеханика для точных задач");
$APPLICATION->SetPageProperty("description", "ЛБТЭК — оптика, оптомеханика и инженерные решения для лабораторий");
$APPLICATION->SetPageProperty("body_class", "page-home");
?>
${workArea}
<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
`);

writeFileSync(join(template, "css", "main.css"), css.replaceAll('url("assets/', 'url("../images/'));
const integrationMainJs = join(template, "js", "main.js");
if (!existsSync(integrationMainJs)) {
  copyFileSync(join(project, "script.js"), integrationMainJs);
}

const assets = new Set();
for (const text of [source, css]) {
  for (const match of text.matchAll(/assets\/([A-Za-z0-9._-]+)/g)) {
    assets.add(match[1]);
  }
}

for (const asset of assets) {
  const sourcePath = join(project, "assets", asset);
  if (!existsSync(sourcePath)) {
    throw new Error(`Ассет не найден: ${sourcePath}`);
  }
  copyFileSync(sourcePath, join(template, "images", asset));
}

console.log(`Главная собрана: ${assets.size} изображений, CSS v${cssVersion}, JS v${jsVersion}.`);
