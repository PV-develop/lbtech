<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-documentation");
$APPLICATION->SetTitle("Документация");
$APPLICATION->AddChainItem("Документация", "/documentation/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Документация</h1></div><p>Документы к товарам находятся в карточке серии; общие документы компании можно запросить здесь.</p></section>

    <section class="catalog-search container" aria-label="Поиск документа по артикулу"><form class="catalog-search-form" action="/search/" role="search"><input type="search" name="q" placeholder="Артикул или серия, например LLS-C30" aria-label="Поиск документа по артикулу" required><button class="button button-primary" type="submit">Найти документы</button></form><div class="catalog-search-examples"><span>Datasheet</span><span>Чертёж</span><span>Инструкция</span><span>PDF на языке оригинала</span></div></section>

    <section class="internal-section container series-description" aria-labelledby="where-title"><div class="section-heading"><div><h2 id="where-title">Где искать документы</h2></div></div><p>Datasheet, габаритный чертёж и инструкция находятся в блоке «Документация» карточки серии. PDF-документы остаются на языке оригинала.</p><p>Если документа нет в карточке, отправьте артикул через форму обращения — менеджер проверит его наличие у производителя.</p></section>

    <section class="internal-section container" aria-labelledby="general-title"><div class="section-heading"><div><h2 id="general-title">Общие документы</h2></div></div><ul class="document-list document-list-files"><li><a class="doc-file doc-file-pdf" href="/support/"><span class="doc-file-body"><span class="doc-file-name">Сертификаты и декларации</span><span class="doc-file-meta">PDF · по запросу</span></span></a></li><li><a class="doc-file doc-file-pdf" href="/support/"><span class="doc-file-body"><span class="doc-file-name">Партнёрские документы</span><span class="doc-file-meta">PDF · по запросу</span></span></a></li><li><a class="doc-file doc-file-pdf" href="/support/"><span class="doc-file-body"><span class="doc-file-name">Каталог компании в PDF</span><span class="doc-file-meta">PDF · по запросу</span></span></a></li><li><a class="doc-file doc-file-pdf" href="/requisites/"><span class="doc-file-body"><span class="doc-file-name">Карточка предприятия</span><span class="doc-file-meta">PDF · реквизиты</span></span></a></li></ul></section>

    <section class="buyers-section container" aria-labelledby="missing-document-title"><div class="buyers-main"><h2 id="missing-document-title">Нет нужного документа?</h2></div><div class="buyers-action"><p>Укажите серию или артикул — менеджер запросит документ у производителя.</p><a class="button button-dark" href="/support/">Запросить у менеджера <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div></section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
