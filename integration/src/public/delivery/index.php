<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-delivery");
$APPLICATION->SetTitle("Доставка");
$APPLICATION->AddChainItem("Доставка", "/delivery/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Доставка</h1></div><p>Доставляем по России транспортной компанией, курьером или через самовывоз. Регион, способ и срок согласуются при подтверждении заявки.</p></section>
    <section class="internal-section container" aria-labelledby="delivery-conditions-title"><div class="section-heading"><div><h2 id="delivery-conditions-title">Способы получения</h2></div></div><div class="material-list"><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 7h11v9H2zM13 10h5l3 3v3h-8zM7 19a1.8 1.8 0 1 0 0-.01M17.5 19a1.8 1.8 0 1 0 0-.01"/></svg><strong>Транспортная компания</strong><span>Доставка до терминала или адреса получателя</span></div><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6.5-5.6-6.5-10.2A6.5 6.5 0 0 1 12 4.5a6.5 6.5 0 0 1 6.5 6.3C18.5 15.4 12 21 12 21z"/><circle cx="12" cy="10.8" r="2.2"/></svg><strong>Курьер</strong><span>По согласованному адресу и времени</span></div><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9l8-5 8 5v11H4zM9 20v-7h6v7"/></svg><strong>Самовывоз</strong><span>После подтверждения готовности заказа</span></div><div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l4 4v14H6zM15 3v4h4M9 12h6M9 16h6"/></svg><strong>Документы</strong><span>Счёт, УПД и сопроводительные документы</span></div></div></section>
    <section class="faq-section container internal-section" aria-labelledby="delivery-faq-title"><div class="faq-intro"><h2 id="delivery-faq-title">Вопросы и ответы</h2><p>О регионе, сроке и получении.</p><div class="faq-actions"><a class="button button-dark" href="/consultation/">Задать вопрос</a></div></div><?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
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
