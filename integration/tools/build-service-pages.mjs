import { copyFileSync, existsSync, mkdirSync, readFileSync, writeFileSync } from "node:fs";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

const root = dirname(dirname(fileURLToPath(import.meta.url)));
const project = dirname(root);
const template = join(root, "src", "local", "templates", "lbtech");

const urls = {
  "index.html": "/",
  "buyers.html": "/buyers/",
  "how-to-order.html": "/how-to-order/",
  "delivery.html": "/delivery/",
  "payment.html": "/payment/",
  "warranty.html": "/warranty/",
  "documentation.html": "/documentation/",
  "requisites.html": "/requisites/",
  "tenders.html": "/tenders/",
  "faq.html": "/faq/",
  "support.html": "/support/",
  "consultation.html": "/consultation/",
  "partnership.html": "/partnership/",
  "product.html": "/catalog/",
  "subcategory.html": "/catalog/optical-components/lenses/plano-convex-lenses/",
  "category.html": "/catalog/optical-components/lenses/",
  "catalog.html": "/catalog/",
  "catalog-root.html": "/catalog/",
  "solutions.html": "/solutions/",
  "solution.html": "/solutions/",
  "services.html": "/services/",
  "service.html": "/services/",
  "knowledge.html": "/knowledge/",
  "article.html": "/knowledge/",
  "search.html": "/search/",
  "not-found-product.html": "/not-found-product/",
  "cart.html": "/cart/",
  "offer.html": "/#contacts",
  "privacy.html": "/#contacts",
};

const pages = {
  "buyers.html": ["Покупателям", "page-buyers"],
  "how-to-order.html": ["Как оформить заказ", "page-how-to-order"],
  "delivery.html": ["Доставка", "page-delivery"],
  "payment.html": ["Оплата", "page-payment"],
  "warranty.html": ["Гарантия и возврат", "page-warranty"],
  "documentation.html": ["Документация", "page-documentation"],
  "requisites.html": ["Реквизиты", "page-requisites"],
  "tenders.html": ["223-ФЗ и 44-ФЗ", "page-tenders"],
  "faq.html": ["Вопросы и ответы", "page-faq"],
  "support.html": ["Форма обращения", "page-support"],
  "partnership.html": ["Партнёрство и дилерам", "page-partnership"],
  "privacy.html": ["Политика конфиденциальности", "page-privacy"],
  "offer.html": ["Публичная оферта", "page-offer"],
  "404.html": ["Страница не найдена", "page-404"],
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
    .replace(/<nav class="breadcrumbs[\s\S]*?<\/nav>/, `<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>`);
}

function notFoundDirections() {
  return `<?php $GLOBALS["lbtechNotFoundSectionsFilter"] = ["CODE" => ["optical-components", "optomechanics", "scientific-systems", "fiber-optics", "motion-control", "photodetection", "laboratory-tools"]]; ?>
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
]); ?>`;
}

function faqComponent() {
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
]); ?>`;
}

const assets = new Set();
for (const [filename, [title, bodyClass]] of Object.entries(pages)) {
  const source = readFileSync(join(project, filename), "utf8");
  for (const match of source.matchAll(/assets\/([A-Za-z0-9._-]+)/g)) {
    assets.add(match[1]);
  }
  const start = source.indexOf('<main id="top">');
  const end = source.indexOf("</main>", start);
  if (start < 0 || end < 0) {
    throw new Error(`Не найден work area в ${filename}`);
  }
  let area = transform(source.slice(source.indexOf(">", start) + 1, end).trim());
  area = area.replace(/<div class="faq-list">[\s\S]*?<\/div>/, faqComponent());
  area = area.replaceAll('<p class="form-note">Демо-режим: данные не отправляются и не сохраняются.</p>', '');
  area = area.replace(/<button class="button button-primary" type="button" data-download-demo>([\s\S]*?)<\/button>/, '<a class="button button-primary" href="/consultation/">$1</a>');
  area = area.replace(/<button class="button button-secondary" type="button" data-download-demo>([\s\S]*?)<\/button>/, '<a class="button button-secondary" href="/consultation/">$1</a>');
  area = area.replace('Скачать карточку PDF', 'Запросить карточку PDF');
  if (filename === "404.html") {
    area = area.replace(/<section class="internal-section container" aria-labelledby="popular-title">[\s\S]*?<\/section>/, `<section class="internal-section container" aria-labelledby="popular-title"><div class="section-heading"><div><h2 id="popular-title">Популярные направления</h2></div></div>${notFoundDirections()}</section>`);
  }
  if (filename === "privacy.html") {
    area = area.replace(/<article class="article-body legal-document">[\s\S]*?<\/article>/, `<article class="article-body legal-document"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/legal-privacy.php", "EDIT_TEMPLATE" => ""], false); ?></article>`);
    area = area.replace('Скачать политику PDF', 'Запросить политику PDF');
  }
  if (filename === "offer.html") {
    area = area.replace(/<article class="article-body legal-document">[\s\S]*?<\/article>/, `<article class="article-body legal-document"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/legal-offer.php", "EDIT_TEMPLATE" => ""], false); ?></article>`);
    area = area.replace('Скачать оферту PDF', 'Запросить оферту PDF');
  }
  if (filename === "partnership.html") {
    area = area.replace('<strong>849</strong>', '<strong><?= lbtechCatalogStats()["elements"] ?></strong>');
    area = area.replace('<strong>8</strong>', '<strong><?= (int) date("Y") - 2018 ?></strong>');
    area = area.replace('<form class="request-form" data-demo-form>', '<form class="request-form" action="/local/ajax/request.php" method="post"><input type="hidden" name="source" value="/partnership/"><input type="hidden" name="request_type" value="partnership"><input type="text" name="company" tabindex="-1" autocomplete="off" hidden>');
    area = area.replace('<input type="text" name="company" required', '<input type="text" name="organization" required');
    area = area.replace('<textarea name="message"', '<textarea name="task"');
  }
  if (filename === "tenders.html") {
    area = area.replace('<form class="catalog-search-form" id="analog-form"><input type="text" required placeholder="Например, LA1131-B" aria-label="Артикул Thorlabs">', '<form class="catalog-search-form" action="/search/" method="get"><input type="search" name="q" required placeholder="Например, LA1131-B" aria-label="Артикул Thorlabs">');
    area = area.replace(/<div class="analog-result"[\s\S]*?<\/div><\/section>/, '</section>');
    area = area.replace('<form class="request-form" id="request-form">', '<form class="request-form" id="request-form" action="/local/ajax/request.php" method="post" enctype="multipart/form-data"><input type="hidden" name="source" value="/tenders/"><input type="hidden" name="request_type" value="tender"><input type="text" name="company" tabindex="-1" autocomplete="off" hidden>');
    area = area.replace('<input id="spec-file" type="file"', '<input id="spec-file" name="spec_file" type="file"');
  }
  if (filename === "support.html") {
    area = area.replace('<form class="request-form" id="request-form">', '<form class="request-form" id="request-form" action="/local/ajax/request.php" method="post" enctype="multipart/form-data"><input type="hidden" name="source" value="/support/"><input type="hidden" name="request_type" value="support"><input type="text" name="company" tabindex="-1" autocomplete="off" hidden>');
    area = area.replace('<input id="spec-file" type="file"', '<input id="spec-file" name="spec_file" type="file"');
    area = area.replace('<textarea name="message"', '<textarea name="task"');
  }
  if (filename === "documentation.html") {
    area = area.replace('<form class="catalog-search-form" action="/catalog/#docs" role="search">', '<form class="catalog-search-form" action="/search/" role="search">');
  }
  const isNotFound = filename === "404.html";
  const destination = isNotFound
    ? join(root, "src", "public", "404.php")
    : join(root, "src", "public", filename.replace(/\.html$/, ""), "index.php");
  mkdirSync(dirname(destination), { recursive: true });
  const pageHeader = isNotFound
    ? `$lbtechNotFoundHasHeader = defined("LBTEX_HEADER_INCLUDED");
if (!$lbtechNotFoundHasHeader) {
    require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
}`
    : `require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";`;
  writeFileSync(destination, `<?php
${isNotFound ? "require_once" : "require"} $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
${isNotFound ? `CHTTP::SetStatus("404 Not Found");
@define("ERROR_404", "Y");
$APPLICATION->SetPageProperty("robots", "noindex, nofollow");` : ""}
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner ${bodyClass}");
$APPLICATION->SetTitle(${JSON.stringify(title)});
$APPLICATION->AddChainItem(${JSON.stringify(title)}, ${JSON.stringify(isNotFound ? "" : `/${filename.replace(/\.html$/, "")}/`)});
${pageHeader}
?>
${area}
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
`);
}

for (const asset of assets) {
  const sourcePath = join(project, "assets", asset);
  if (!existsSync(sourcePath)) {
    throw new Error(`Ассет не найден: ${sourcePath}`);
  }
  mkdirSync(join(template, "images"), { recursive: true });
  copyFileSync(sourcePath, join(template, "images", asset));
}

console.log(`Страницы покупателей собраны: ${Object.keys(pages).length}, ассетов: ${assets.size}.`);
