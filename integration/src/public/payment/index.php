<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-payment");
$APPLICATION->SetTitle("Оплата");
$APPLICATION->AddChainItem("Оплата", "/payment/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Оплата</h1></div><p>Онлайн-оплаты на сайте нет. Менеджер проверяет заявку, подтверждает стоимость и срок, затем присылает счёт или КП в PDF.</p></section>
    <section class="internal-section container" aria-labelledby="payment-conditions-title"><div class="section-heading"><div><h2 id="payment-conditions-title">Условия оплаты</h2></div></div><div class="material-list"><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l4 4v14H6zM15 3v4h4M9 12h6M9 16h6"/></svg><strong>Счёт</strong><span>На основании согласованной спецификации</span></div><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="7.5" cy="7.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/><path d="M18 5 6 19"/></svg><strong>НДС</strong><span>Отражается в счёте и документах</span></div><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><strong>Отсрочка</strong><span>Обсуждается с менеджером по условиям договора</span></div><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l4 4v14H6zM15 3v4h4"/><path d="m9 15 2 2 4-4"/></svg><strong>Договор и ЭДО</strong><span>Документы и электронный документооборот по согласованию</span></div></div></section>
    <section class="faq-section container internal-section" aria-labelledby="payment-faq-title"><div class="faq-intro"><h2 id="payment-faq-title">Вопросы и ответы</h2><p>О счёте и условиях оплаты.</p><div class="faq-actions"><a class="button button-dark" href="/consultation/">Задать вопрос</a></div></div><?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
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
]); ?></section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
