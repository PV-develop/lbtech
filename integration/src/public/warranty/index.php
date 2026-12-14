<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-warranty");
$APPLICATION->SetTitle("Гарантия и возврат");
$APPLICATION->AddChainItem("Гарантия и возврат", "/warranty/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Гарантия и возврат</h1></div><p>Порядок обращения по гарантии, несоответствию и возврату поставки. При вопросе укажите номер заявки, артикул и описание проблемы — менеджер подтвердит порядок проверки и дальнейшие действия.</p></section>
    <section class="internal-section container" aria-labelledby="warranty-conditions-title"><div class="section-heading"><div><h2 id="warranty-conditions-title">Что важно знать</h2></div></div><div class="material-list"><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v6c0 4-3 7-7 9-4-2-7-5-7-9V6z"/><path d="m9 11.5 2 2 4-4.5"/></svg><strong>Срок гарантии</strong><span>По документам на конкретную серию или производителя</span></div><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m15.5 15.5 4.5 4.5"/></svg><strong>Проверка</strong><span>Фото, параметры и обстоятельства обращения</span></div><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-3"/></svg><strong>Возврат</strong><span>Порядок и транспортные расходы определяются по условиям поставки</span></div><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l4 4v14H6zM15 3v4h4M9 12h6M9 16h6"/></svg><strong>Документы</strong><span>Номер заявки, УПД и сопроводительная информация</span></div></div></section>
    <section class="faq-section container internal-section" aria-labelledby="warranty-faq-title"><div class="faq-intro"><h2 id="warranty-faq-title">Вопросы и ответы</h2><p>О гарантии и порядке возврата.</p><div class="faq-actions"><a class="button button-dark" href="/consultation/">Задать вопрос</a></div></div><?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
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
