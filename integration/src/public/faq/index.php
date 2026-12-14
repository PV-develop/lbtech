<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-faq");
$APPLICATION->SetTitle("Вопросы и ответы");
$APPLICATION->AddChainItem("Вопросы и ответы", "/faq/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Вопросы и ответы</h1></div><p>Заказ, оплата, доставка, аналоги, документы и гарантия — короткие ответы в одном месте.</p></section>

    <section class="internal-section container faq-layout" aria-labelledby="faq-list-title">
      <form class="catalog-search-form faq-search-form" id="faq-search-form" aria-label="Поиск по вопросам"><input type="search" id="faq-search-input" placeholder="Начните вводить вопрос" aria-label="Поиск по вопросам"><button class="button button-primary" type="submit">Найти ответ</button></form>
      <div class="faq-aside"><div class="faq-panel"><div class="section-heading"><div><h2 id="faq-list-title">Темы</h2></div></div><div class="parameter-filters faq-topics" aria-label="Темы вопросов"><button class="parameter-filter" type="button" data-faq-topic="all" aria-pressed="true">Все</button><button class="parameter-filter" type="button" data-faq-topic="order" aria-pressed="false">Заказ</button><button class="parameter-filter" type="button" data-faq-topic="payment" aria-pressed="false">Оплата</button><button class="parameter-filter" type="button" data-faq-topic="delivery" aria-pressed="false">Доставка</button><button class="parameter-filter" type="button" data-faq-topic="analogs" aria-pressed="false">Аналоги</button><button class="parameter-filter" type="button" data-faq-topic="documents" aria-pressed="false">Документы</button><button class="parameter-filter" type="button" data-faq-topic="warranty" aria-pressed="false">Гарантия</button></div><p class="filter-result-meta" id="faq-result-meta" aria-live="polite">Показано вопросов: 8</p></div></div>
      <div class="faq-content"><?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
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
]); ?><div class="filter-empty" id="faq-empty" hidden><h3>Ответ не найден</h3><p>Измените запрос или задайте вопрос через форму обращения.</p></div></div></section>

    <section class="buyers-section container" aria-labelledby="faq-support-title"><div class="buyers-main"><h2 id="faq-support-title">Не нашли ответ?</h2></div><div class="buyers-action"><p>Опишите вопрос — направим его менеджеру или инженеру.</p><a class="button button-dark" href="/support/">Перейти к форме обращения <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div></section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
