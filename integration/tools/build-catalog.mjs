import { copyFileSync, existsSync, mkdirSync, readFileSync, writeFileSync } from "node:fs";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

const root = dirname(dirname(fileURLToPath(import.meta.url)));
const project = dirname(root);
const template = join(root, "src", "local", "templates", "lbtech");
const catalogTemplate = join(template, "components", "bitrix", "catalog", "main");

const urls = {
  "index.html": "/",
  "catalog-root.html": "/catalog/",
  "catalog.html": "/catalog/optomechanics/",
  "category.html": "/catalog/optical-components/lenses/",
  "subcategory.html": "/catalog/optical-components/lenses/plano-convex-lenses/",
  "product.html": "/catalog/scientific-systems/cage-30/",
  "solutions.html": "/#solutions",
  "solution.html": "/#solutions",
  "knowledge.html": "/#knowledge",
  "knowledge-rubric.html": "/#knowledge",
  "article.html": "/#knowledge",
  "services.html": "/#services",
  "service.html": "/#services",
  "consultation.html": "/consultation/",
  "buyers.html": "/#buyers",
  "delivery.html": "/#buyers",
  "payment.html": "/#buyers",
  "warranty.html": "/#buyers",
  "how-to-order.html": "/#buyers",
  "tenders.html": "/#buyers",
  "faq.html": "/#faq",
  "requisites.html": "/#contacts",
  "documentation.html": "/#buyers",
  "support.html": "/#request",
  "about.html": "/#about",
  "about-detail.html": "/#about",
  "partnership.html": "/partnership/",
  "contacts.html": "/#contacts",
  "search.html": "/search/",
  "not-found-product.html": "/not-found-product/",
  "404.html": "/",
  "cart.html": "/cart/",
  "checkout.html": "/#request",
  "order-success.html": "/#request",
  "offer.html": "/#contacts",
  "privacy.html": "/#contacts",
  "review.html": "/",
};

function transform(html) {
  return html
    .replaceAll('"assets/', '"<?= SITE_TEMPLATE_PATH ?>/images/')
    .replace(/(href|action)="([a-z0-9-]+\.html)([^"]*)"/g, (match, attribute, file, suffix) => {
      if (!urls[file]) {
        throw new Error(`Нет URL для ${file}`);
      }
      return `${attribute}="${urls[file]}${suffix}"`;
    })
    .replace(/(<div class="buyers-action">[\s\S]*?href=")\/#request(")/, '$1/not-found-product/$2')
    .replace(/<nav class="breadcrumbs[\s\S]*?<\/nav>/, `<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>`)
    .replace(/<h1([^>]*)>[\s\S]*?<\/h1>/, "<h1$1><?php $APPLICATION->ShowTitle(false); ?></h1>");
}

function workArea(filename) {
  const source = readFileSync(join(project, filename), "utf8");
  const start = source.indexOf('<main id="top">');
  const end = source.indexOf("</main>", start);
  if (start < 0 || end < 0) {
    throw new Error(`Нет work area в ${filename}`);
  }
  return transform(source.slice(source.indexOf(">", start) + 1, end).trim());
}

function homeDirections() {
  return `<?php $lbtechHomeSectionsFilter = ["UF_SHOW_HOME" => 1]; ?>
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
]); ?>`;
}

const globalCount = `<span class="page-count"><?= lbtechCatalogStats()["elements"] ?> <?= lbtechPlural(lbtechCatalogStats()["elements"], "позиция", "позиции", "позиций") ?></span>`;
const sectionCount = `<span class="page-count"><?= lbtechSectionElementCount(lbtechCurrentSectionId($arResult)) ?> <?= lbtechPlural(lbtechSectionElementCount(lbtechCurrentSectionId($arResult)), "позиция", "позиции", "позиций") ?></span>`;

function seriesComponent(gridId, gridClass, ariaLabel) {
  return `<?php $APPLICATION->IncludeComponent("bitrix:catalog.section", "home-popular", [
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
    "GRID_ID" => ${JSON.stringify(gridId)},
    "GRID_CLASS" => ${JSON.stringify(gridClass)},
    "ARIA_LABEL" => ${JSON.stringify(ariaLabel)},
    "SLIDER" => ${JSON.stringify(gridId !== "" ? "Y" : "N")},
]); ?>`;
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

function secondarySections($sectionId, $filterName = "", $showAll = false, $topDepth = 1) {
  const filter = $filterName ? `"FILTER_NAME" => "${$filterName}",` : "";
  return `<?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "secondary", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("catalog"),
    "SECTION_ID" => ${$sectionId},
    "TOP_DEPTH" => ${$topDepth},
    "SECTION_FIELDS" => ["ID", "NAME", "CODE", "SORT"],
    "SECTION_USER_FIELDS" => ["UF_ICON"],
    ${filter}
    "COUNT_ELEMENTS" => "N",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "Y",
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "ADD_SECTIONS_CHAIN" => "N",
    "SHOW_PARENT_NAME" => "N",
    "HIDE_SECTION_NAME" => "N",
    "SHOW_ALL_LINK" => "${$showAll ? "Y" : "N"}",
    "ALL_URL" => "/catalog/",
    "ALL_LABEL" => "Все направления",
], $component); ?>`;
}

function relatedPublications(title) {
  return `<?php $relatedTitle = "${title}"; include __DIR__ . "/related-publications.php"; ?>`;
}

function relatedFaq(description) {
  return `<?php $relatedDescription = "${description}"; include __DIR__ . "/related-faq.php"; ?>`;
}

function globalFaq() {
  return `<?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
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
], $component); ?>`;
}

const rootArea = workArea("catalog-root.html")
  .replace('action="/catalog/optical-components/lenses/plano-convex-lenses/"', 'action="/search/"')
  .replaceAll("<span>LA1131-B</span>", "<span>LA1131</span>")
  .replace(/<span class="page-count">[\s\S]*?<\/span>/, globalCount)
  .replace("13 направлений для лабораторий", `<?= lbtechCatalogStats()["sections"] ?> <?= lbtechPlural(lbtechCatalogStats()["sections"], "направление", "направления", "направлений") ?> для лабораторий`)
  .replace(/<h2 id="catalog-title">13 направлений каталога<\/h2>/, `<h2 id="catalog-title"><?= lbtechCatalogStats()["sections"] ?> <?= lbtechPlural(lbtechCatalogStats()["sections"], "направление", "направления", "направлений") ?> каталога</h2>`)
  .replace(/<p>849 позиций для лабораторий,<br> исследований и производства<\/p>/, `<p><?= lbtechCatalogStats()["elements"] ?> <?= lbtechPlural(lbtechCatalogStats()["elements"], "позиция", "позиции", "позиций") ?> для лабораторий,<br> исследований и производства</p>`)
  .replace(/<div class="catalog-featured">[\s\S]*?(?=\s*<\/section>)/, homeDirections())
  .replace(/<div class="solutions-grid"[\s\S]*?<\/div>/, homeSolutions())
  .replace(/<div class="faq-list">[\s\S]*?<\/div>/, globalFaq())
  .replace('<a class="section-link" href="/#solutions">Все решения', '<a class="section-link" href="/solutions/">Все решения');

mkdirSync(catalogTemplate, { recursive: true });
writeFileSync(join(catalogTemplate, "sections.php"), `<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$APPLICATION->SetPageProperty("body_class", "page-inner page-catalog-root");
?>
${rootArea}
`);

for (const [filename, target] of [
  ["catalog.html", "section-direction.php"],
  ["category.html", "section-category.php"],
  ["subcategory.html", "section-subcategory.php"],
]) {
  let area = workArea(filename).replace(/<span class="page-count">[\s\S]*?<\/span>/, sectionCount);
  if (filename === "catalog.html") {
    area = area.replace(/<section class="internal-section container" aria-labelledby="categories-title">[\s\S]*?<\/section>/, `<section class="internal-section container" aria-labelledby="categories-title"><div class="section-heading"><div><h2 id="categories-title">Категории направления</h2></div></div>${secondarySections("lbtechCurrentSectionId($arResult)", "", true)}</section>`);
    area = area.replace(/<div class="solutions-grid">[\s\S]*?<\/div>/, homeSolutions());
    area = area.replace(/<section class="internal-section container" aria-labelledby="articles-title">[\s\S]*?<\/section>/, relatedPublications("Статьи по направлению"));
  }
  if (filename === "category.html") {
    area = area.replace(/<section class="internal-section container" aria-labelledby="subcategories-title">[\s\S]*?<\/section>/, `<section class="internal-section container" aria-labelledby="subcategories-title"><div class="section-heading"><div><h2 id="subcategories-title">Подкатегории</h2></div></div>${secondarySections("lbtechCurrentSectionId($arResult)")}</section>`);
    area = area.replace(/<section class="internal-section container" aria-labelledby="articles-title">[\s\S]*?<\/section>/, relatedPublications("Статьи и гайд"));
  }
  if (filename === "subcategory.html") {
    area = area.replaceAll('<p class="form-note">Демо-режим: данные не отправляются и не сохраняются.</p>', '');
    area = area.replace('<form class="custom-size-form" id="custom-size-form">', '<form class="custom-size-form" id="custom-size-form" action="/not-found-product/" method="get"><input type="hidden" name="scenario" value="parameters"><input type="hidden" name="type" value="Линза">');
    area = area.replace('<input type="number" min="1" required placeholder=" "><span>Диаметр, мм</span>', '<input type="number" name="diameter" min="1" required placeholder=" "><span>Диаметр, мм</span>');
    area = area.replace('<input type="number" min="1" required placeholder=" "><span>Фокусное, мм</span>', '<input type="number" name="focal" min="1" required placeholder=" "><span>Фокусное, мм</span>');
    area = area.replace('<select required aria-label="Материал">', '<select name="material" required aria-label="Материал">');
    area = area.replace(/<section class="internal-section container" aria-labelledby="related-title">[\s\S]*?<\/section>/, `<?php
$currentSection = CIBlockSection::GetList([], ["IBLOCK_ID" => lbtechIblockId("catalog"), "ID" => lbtechCurrentSectionId($arResult)], false, ["ID", "IBLOCK_SECTION_ID"])->Fetch();
$relatedSectionIds = array_filter([(int) ($currentSection["IBLOCK_SECTION_ID"] ?? 0)]);
$optomechanics = CIBlockSection::GetList([], ["IBLOCK_ID" => lbtechIblockId("catalog"), "CODE" => "optomechanics"], false, ["ID"])->Fetch();
if ($optomechanics) {
    $relatedSectionIds[] = (int) $optomechanics["ID"];
}
$relatedSectionIds = array_values(array_unique($relatedSectionIds));
$GLOBALS["lbtechRelatedSectionsFilter"] = ["ID" => $relatedSectionIds];
?>
<section class="internal-section container" aria-labelledby="related-title"><div class="section-heading"><div><h2 id="related-title">Сопутствующие разделы</h2></div></div>${secondarySections(0, "lbtechRelatedSectionsFilter", false, 2)}</section>`);
    area = area.replace('<section class="internal-section container" aria-labelledby="choice-title">', `<?php $guide = CIBlockElement::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => lbtechIblockId("publications"), "ACTIVE" => "Y", "PROPERTY_RELATED_SECTIONS" => lbtechCurrentSectionId($arResult)], false, ["nTopCount" => 1], ["ID", "CODE"])->Fetch(); ?>
<section class="internal-section container" aria-labelledby="choice-title">`);
    area = area.replace('href="/#knowledge"', 'href="<?= $guide && $guide["CODE"] ? "/knowledge/" . $guide["CODE"] . "/" : "/knowledge/" ?>"');
  }
  if (filename === "catalog.html") {
    area = area.replace(/<section class="internal-section container" id="popular"[\s\S]*?<\/section>/, `<section class="internal-section container" id="popular" aria-labelledby="popular-title">
      <div class="section-heading"><div><h2 id="popular-title">Популярные серии</h2></div><div class="series-heading-actions"><div class="series-slider-controls" aria-label="Управление слайдером популярных серий"><button class="hero-slider-button" type="button" data-series-direction="previous" aria-label="Предыдущие серии" aria-controls="series-grid" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg></button><button class="hero-slider-button" type="button" data-series-direction="next" aria-label="Следующие серии" aria-controls="series-grid"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></button></div></div></div>
      ${seriesComponent("series-grid", "", "Популярные серии")}
    </section>`);
  }
  if (filename === "category.html") {
    area = area.replace(/<div class="series-grid series-grid-static">[\s\S]*?(?=\s*<div class="filter-empty")/, seriesComponent("", "series-grid-static", "Серии категории"));
    area = area.replace("Показано серий: 6", `Показано серий: <?= lbtechSectionElementCount(lbtechCurrentSectionId($arResult)) ?>`);
  }
  if (filename === "subcategory.html") {
    area = area.replace("Показано моделей: 8", `<?php
$modelGroups = lbtechSectionModelGroups(lbtechCurrentSectionId($arResult));
$modelCount = array_sum(array_map(static fn($group) => count($group["MODELS"]), $modelGroups));
?>Показано моделей: <?= $modelCount ?>`);
    area = area.replace(/<div class="series-group">[\s\S]*?(?=\s*<p class="copy-feedback")/, `<?php
if (defined("BX_COMP_MANAGED_CACHE")) {
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . lbtechIblockId("catalog"));
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . lbtechIblockId("catalog_offers"));
}
?>
<?php foreach ($modelGroups as $seriesGroup): ?>
      <div class="series-group"><div class="series-group-heading"><h3>Серия <?= $seriesGroup["NAME"] ?></h3><a class="section-link" href="<?= $seriesGroup["URL"] ?>">Карточка серии <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div><div class="models-table-wrap" tabindex="0" role="region" aria-label="Модели серии <?= htmlspecialcharsbx($seriesGroup["NAME"]) ?>"><table class="models-table"><thead><tr><th>Артикул</th><th>Ø</th><th>f</th><th>Материал</th><th>Thorlabs</th><th></th></tr></thead><tbody>
        <?php foreach ($seriesGroup["MODELS"] as $model): ?>
        <tr data-model-row data-diameter="<?= $model["DIAMETER"] ?>" data-material="<?= $model["MATERIAL_KEY"] ?>" data-wave-min="<?= $model["WAVE_MIN"] ?>" data-wave-max="<?= $model["WAVE_MAX"] ?>"><td data-label="Артикул"><span class="model-id"><button class="model-article" type="button" data-copy="<?= $model["ARTICLE"] ?>"><?= $model["ARTICLE"] ?></button><span class="stock-chip<?= $model["STOCK_TEXT"] === "На складе" ? "" : " stock-chip-order" ?>"><?= $model["STOCK_TEXT"] ?></span></span></td><td data-label="Ø"><?= str_replace(".", ",", $model["DIAMETER"]) ?> мм</td><td data-label="f"><?= $model["FOCAL"] ?> мм</td><td data-label="Материал"><?= $model["MATERIAL"] ?></td><td data-label="Thorlabs"><?= $model["THORLABS"] ?></td><td><span class="model-buy"><span class="qty-stepper" hidden><button class="qty-step" type="button" data-step="-1" aria-label="Уменьшить количество">−</button><input class="model-quantity" type="number" value="1" min="1" max="99" aria-label="Количество <?= $model["ARTICLE"] ?>"><button class="qty-step" type="button" data-step="1" aria-label="Увеличить количество">+</button></span><button class="button model-add" type="button" data-model-add="<?= $model["ARTICLE"] ?>" data-offer-id="<?= $model["ID"] ?>" aria-pressed="false">В корзину</button></span></td></tr>
        <?php endforeach; ?>
      </tbody></table></div></div>
<?php endforeach; ?>
`);
  }
  if (filename === "catalog.html") {
    area = area.replace(/<section class="faq-section container internal-section"[\s\S]*?<\/section>/, relatedFaq("О совместимости, наличии и подборе оборудования."));
  }
  if (filename === "category.html") {
    area = area.replace(/<section class="faq-section container internal-section"[\s\S]*?<\/section>/, relatedFaq("О параметрах и выборе линз."));
  }
  if (filename === "subcategory.html") {
    area = area.replace(/<section class="faq-section container internal-section"[\s\S]*?<\/section>/, relatedFaq("О выборе плосковыпуклых линз."));
  }
  writeFileSync(join(catalogTemplate, target), area.replace(/[ \t]+$/gm, ""));
}

writeFileSync(join(catalogTemplate, "section.php"), `<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$currentSectionId = lbtechCurrentSectionId($arResult);
$currentSection = $currentSectionId > 0 ? Bitrix\\Iblock\\SectionTable::getList([
    "select" => ["ID", "NAME", "DESCRIPTION", "DEPTH_LEVEL"],
    "filter" => ["ID" => $currentSectionId, "ACTIVE" => "Y"],
])->fetch() : null;
$depth = (int) ($currentSection["DEPTH_LEVEL"] ?? 1);
if ($currentSection) {
    $APPLICATION->SetTitle($currentSection["NAME"]);
    if ($currentSection["DESCRIPTION"] !== "") {
        $APPLICATION->SetPageProperty("description", $currentSection["DESCRIPTION"]);
    }
    lbtechAddCatalogSectionChain($currentSectionId);
}
$bodyClass = $depth >= 3 ? "page-subcategory" : ($depth === 2 ? "page-category" : "page-catalog");
$APPLICATION->SetPageProperty("body_class", "page-inner " . $bodyClass);
$templateFile = $depth >= 3 ? "section-subcategory.php" : ($depth === 2 ? "section-category.php" : "section-direction.php");
require $_SERVER["DOCUMENT_ROOT"] . "/" . $this->GetFolder() . "/" . $templateFile;
?>
`);

function seriesArea() {
  let area = workArea("product.html");
  area = area.replace(/<h1([^>]*)>[\s\S]*?<\/h1>/, `<h1$1><?= $arResult["NAME"] ?></h1>`);
  area = area.replace(/<div class="product-gallery"[\s\S]*?(?=\s*<div class="product-summary">)/, `<div class="product-gallery" aria-label="Изображения товара">
    <?php $firstImage = $arResult["GALLERY"][0]; ?>
    <div class="product-gallery-main"><img id="series-main-image" src="<?= $firstImage["SRC"] ?>" alt="<?= htmlspecialcharsbx($firstImage["ALT"]) ?>" width="<?= (int) $firstImage["WIDTH"] ?>" height="<?= (int) $firstImage["HEIGHT"] ?>"></div>
    <div class="product-thumbnails" aria-label="Выбрать изображение">
    <?php foreach ($arResult["GALLERY"] as $index => $image): ?>
        <button class="product-thumbnail" type="button" aria-pressed="<?= $index === 0 ? "true" : "false" ?>" data-full="<?= $image["SRC"] ?>" data-alt="<?= htmlspecialcharsbx($image["ALT"]) ?>"><img src="<?= $image["SRC"] ?>" alt="" width="<?= (int) $image["WIDTH"] ?>" height="<?= (int) $image["HEIGHT"] ?>" loading="lazy"></button>
    <?php endforeach; ?>
    </div>
</div>`);
  area = area.replace(/<span class="product-brand">[\s\S]*?<\/span>/, `<span class="product-brand"><?= $arResult["PROPERTIES"]["BRAND"]["VALUE"] ?? "LLS" ?><?= !empty($arResult["SECTION"]["NAME"]) ? " · " . $arResult["SECTION"]["NAME"] : "" ?></span>`);
  area = area.replace(/<div class="product-meta">[\s\S]*?<\/div>/, `<div class="product-meta"><span><?= $arResult["MODEL_COUNT"] ?> <?= lbtechPlural($arResult["MODEL_COUNT"], "модель и модификация", "модели и модификации", "моделей и модификаций") ?></span><span>Серия <?= $arResult["PROPERTIES"]["SERIES_CODE"]["VALUE"] ?? "" ?></span></div>`);
  area = area.replace(/<ul class="series-benefits">[\s\S]*?<\/ul>/, `<ul class="series-benefits">
    <?php foreach ($arResult["PROPERTIES"]["BENEFITS"]["VALUE"] ?? [] as $benefit): ?>
    <li><?= $benefit ?></li>
    <?php endforeach; ?>
</ul>`);
  area = area.replace(/<tbody>[\s\S]*?<\/tbody>/, `<tbody>
    <?php foreach ($arResult["MODELS"] as $model): ?>
    <tr>
        <td data-label="Артикул"><span class="model-id"><button class="model-article" type="button" data-copy="<?= $model["ARTICLE"] ?>" title="Скопировать артикул"><?= $model["ARTICLE"] ?></button><span class="stock-chip<?= $model["STOCK_TEXT"] === "На складе" ? "" : " stock-chip-order" ?>"><?= $model["STOCK_TEXT"] ?></span></span></td>
        <td data-label="Посадка"><?= $model["SEAT"] ?></td>
        <td data-label="Стандарт"><?= $model["STANDARD"] ?></td>
        <td data-label="Аналог Thorlabs"><?= $model["THORLABS"] ?></td>
        <td><span class="model-buy"><span class="qty-stepper" hidden><button class="qty-step" type="button" data-step="-1" aria-label="Уменьшить количество">−</button><input class="model-quantity" type="number" value="1" min="1" max="99" aria-label="Количество <?= $model["ARTICLE"] ?>"><button class="qty-step" type="button" data-step="1" aria-label="Увеличить количество">+</button></span><button class="button model-add" type="button" data-model-add="<?= $model["ARTICLE"] ?>" data-offer-id="<?= $model["ID"] ?>" aria-pressed="false">В корзину</button></span></td>
    </tr>
    <?php endforeach; ?>
</tbody>`);
  area = area.replace('<tr><th scope="row">Количество моделей</th><td>6</td></tr>', `<tr><th scope="row">Количество моделей</th><td><?= $arResult["MODEL_COUNT"] ?></td></tr>`);
  area = area.replace(/<section class="series-block container series-description"[\s\S]*?<\/section>/, `<section class="series-block container series-description" aria-labelledby="description-title">
    <div class="section-heading"><div><h2 id="description-title">Описание и применение</h2></div></div>
    <?= $arResult["DETAIL_TEXT"] ?>
</section>`);
  area = area.replace(/\s*<\?php \$APPLICATION->IncludeComponent\("bitrix:breadcrumb"[\s\S]*?\?>/, "");
  return area;
}

const seriesTemplateArea = seriesArea();
const seriesTemplatePath = join(template, "components", "bitrix", "catalog.element", "series");
mkdirSync(seriesTemplatePath, { recursive: true });
const seriesTemplateFile = join(seriesTemplatePath, "template.php");
if (!existsSync(seriesTemplateFile)) {
  writeFileSync(seriesTemplateFile, `<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ID"])) {
    return;
}
$this->AddEditAction($arResult["ID"], $arResult["EDIT_LINK"], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_EDIT"));
$this->AddDeleteAction($arResult["ID"], $arResult["DELETE_LINK"], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
?>
${seriesTemplateArea}
`);
}

writeFileSync(join(catalogTemplate, "element.php"), `<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$currentElement = lbtechCurrentElement($arResult);
if ($currentElement) {
    $APPLICATION->SetTitle($currentElement["NAME"]);
    lbtechAddCatalogSectionChain((int) $currentElement["IBLOCK_SECTION_ID"]);
    $APPLICATION->AddChainItem($currentElement["NAME"], "");
}
$APPLICATION->SetPageProperty("body_class", "page-inner page-product");
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
if ($currentElement) {
    $APPLICATION->IncludeComponent("bitrix:catalog.element", "series", [
        "IBLOCK_TYPE" => "lbtech",
        "IBLOCK_ID" => lbtechIblockId("catalog"),
        "ELEMENT_ID" => $currentElement["ID"],
        "PROPERTY_CODE" => ["SERIES_CODE", "BRAND", "BENEFITS", "GALLERY"],
        "OFFERS_PROPERTY_CODE" => ["SEAT", "STANDARD", "THORLABS", "STOCK_TEXT"],
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => 3600,
        "CACHE_GROUPS" => "N",
        "DISPLAY_PANEL" => "Y",
        "ADD_SECTIONS_CHAIN" => "N",
        "ADD_ELEMENT_CHAIN" => "N",
        "SET_TITLE" => "N",
        "SET_BROWSER_TITLE" => "N",
        "SET_META_KEYWORDS" => "N",
        "SET_META_DESCRIPTION" => "N",
        "SHOW_SKU_DESCRIPTION" => "N",
        "USE_PRODUCT_QUANTITY" => "N",
        "PRICE_CODE" => [],
        "USE_PRICE_COUNT" => "N",
        "SHOW_PRODUCTS_WITH_PRICE" => "N",
        "BASKET_URL" => "/#request",
        "ACTION_VARIABLE" => "action",
        "PRODUCT_ID_VARIABLE" => "id",
    ]);
}
?>
`);

mkdirSync(join(root, "src", "public", "catalog"), { recursive: true });
writeFileSync(join(root, "src", "public", "catalog", "index.php"), `<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
$APPLICATION->SetTitle("Каталог оптики и оптомеханики");
$APPLICATION->AddChainItem("Каталог", "/catalog/");
$APPLICATION->IncludeComponent("bitrix:catalog", "main", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("catalog"),
    "SEF_MODE" => "Y",
    "SEF_FOLDER" => "/catalog/",
    "SEF_URL_TEMPLATES" => [
        "sections" => "",
        "section" => "#SECTION_CODE_PATH#/",
        "element" => "#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
    ],
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "Y",
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "SET_TITLE" => "Y",
    "SET_BROWSER_TITLE" => "Y",
    "SET_META_KEYWORDS" => "Y",
    "SET_META_DESCRIPTION" => "Y",
    "SET_STATUS_404" => "Y",
    "SHOW_404" => "Y",
    "FILE_404" => "/404.php",
    "PRICE_CODE" => [],
    "USE_PRICE_COUNT" => "N",
    "SHOW_PRODUCTS_WITH_PRICE" => "N",
    "USE_FILTER" => "N",
    "SHOW_ALL_WO_SECTION" => "Y",
    "USE_COMPARE" => "N",
    "SHOW_TOP_ELEMENTS" => "N",
    "SECTION_COUNT_ELEMENTS" => "N",
    "SECTION_TOP_DEPTH" => 1,
    "SECTIONS_VIEW_MODE" => "LIST",
    "SECTIONS_SHOW_PARENT_NAME" => "N",
    "PAGE_ELEMENT_COUNT" => 20,
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "INCLUDE_SUBSECTIONS" => "Y",
    "BASKET_URL" => "/#request",
    "USE_MAIN_ELEMENT_SECTION" => "Y",
    "STRICT_SECTION_CHECK" => "N",
]);
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
`);

writeFileSync(join(root, "src", "public", "urlrewrite.php"), `<?php
$arUrlRewrite = [
    [
        "CONDITION" => "#^/services/([a-z0-9-]+)/$#",
        "RULE" => "ELEMENT_CODE=$1",
        "ID" => "",
        "PATH" => "/services/detail.php",
    ],
    [
        "CONDITION" => "#^/solutions/([a-z0-9-]+)/$#",
        "RULE" => "ELEMENT_CODE=$1",
        "ID" => "",
        "PATH" => "/solutions/detail.php",
    ],
    [
        "CONDITION" => "#^/knowledge/#",
        "RULE" => "",
        "ID" => "bitrix:news",
        "PATH" => "/knowledge/index.php",
    ],
    [
        "CONDITION" => "#^/catalog/#",
        "RULE" => "",
        "ID" => "bitrix:catalog",
        "PATH" => "/catalog/index.php",
    ],
];
`);

const internalCss = join(template, "css", "internal.css");
const internalCssSource = readFileSync(join(project, "internal.css"), "utf8");
if (!existsSync(internalCss)) {
  writeFileSync(internalCss, internalCssSource.replaceAll('url("assets/', 'url("../images/'));
}
const internalJs = join(template, "js", "internal.js");
if (!existsSync(internalJs)) {
  copyFileSync(join(project, "internal.js"), internalJs);
}

const assets = new Set();
for (const filename of ["catalog-root.html", "catalog.html", "category.html", "subcategory.html", "product.html"]) {
  const text = readFileSync(join(project, filename), "utf8");
  for (const match of text.matchAll(/assets\/([A-Za-z0-9._-]+)/g)) {
    assets.add(match[1]);
  }
}
for (const match of internalCssSource.matchAll(/assets\/([A-Za-z0-9._-]+)/g)) {
  assets.add(match[1]);
}
for (const asset of assets) {
  const sourcePath = join(project, "assets", asset);
  if (!existsSync(sourcePath)) {
    throw new Error(`Ассет не найден: ${sourcePath}`);
  }
  copyFileSync(sourcePath, join(template, "images", asset));
}

console.log(`Каталог собран: 5 макетов, ${assets.size} дополнительных изображений.`);
