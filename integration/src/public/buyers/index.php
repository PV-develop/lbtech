<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-buyers");
$APPLICATION->SetTitle("Покупателям");
$APPLICATION->AddChainItem("Покупателям", "/buyers/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Покупателям</h1></div><p>Условия заказа, оплаты, доставки и закупки для организаций — в одном разделе.</p></section>

    <section class="internal-section container" aria-labelledby="conditions-title"><div class="conditions-band"><h2 id="conditions-title">Главные условия</h2><div class="conditions-band-grid"><div class="conditions-band-item"><strong>Доставка по России</strong><span>Транспортная компания, курьер или самовывоз</span></div><div class="conditions-band-item"><strong>Оплата по счёту</strong><span>Счёт выставляет менеджер после заявки</span></div><div class="conditions-band-item"><strong>223-ФЗ и 44-ФЗ</strong><span>Документы и спецификация для закупки</span></div></div></div></section>

    <section class="internal-section container" aria-labelledby="pages-title"><div class="section-heading"><div><h2 id="pages-title">Разделы для покупателя</h2></div></div><div class="directions-grid directions-grid-auto">
      <a class="direction-card direction-card-nav" href="/how-to-order/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg><div class="direction-card-heading"><h3>Как оформить заказ</h3></div><p>Порядок без регистрации</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <a class="direction-card direction-card-nav" href="/delivery/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 7h11v9H2zM13 10h5l3 3v3h-8zM7 19a1.8 1.8 0 1 0 0-.01M17.5 19a1.8 1.8 0 1 0 0-.01"/></svg><div class="direction-card-heading"><h3>Доставка</h3></div><p>Регионы и способы</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <a class="direction-card direction-card-nav" href="/payment/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l4 4v14H6zM15 3v4h4M9 12h6M9 16h6"/></svg><div class="direction-card-heading"><h3>Оплата</h3></div><p>Только по счёту</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <a class="direction-card direction-card-nav" href="/warranty/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg><div class="direction-card-heading"><h3>Гарантия и возврат</h3></div><p>Условия и порядок</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <a class="direction-card direction-card-nav" href="/documentation/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg><div class="direction-card-heading"><h3>Документация</h3></div><p>Документы и поиск по артикулу</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <a class="direction-card direction-card-nav" href="/requisites/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 22h18M6 18v-7M10 18v-7M14 18v-7M18 18v-7M12 2 3 8h18z"/></svg><div class="direction-card-heading"><h3>Реквизиты</h3></div><p>Данные для договора и счёта</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <a class="direction-card direction-card-nav" href="/tenders/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/></svg><div class="direction-card-heading"><h3>223-ФЗ и 44-ФЗ</h3></div><p>Документы и аналог импортной позиции</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <a class="direction-card direction-card-nav" href="/faq/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg><div class="direction-card-heading"><h3>Вопросы и ответы</h3></div><p>Все темы и поиск</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <a class="direction-card direction-card-nav" href="/support/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><div class="direction-card-heading"><h3>Форма обращения</h3></div><p>Вопрос по заказу и документам</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <a class="direction-card direction-card-nav" href="/consultation/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 13v-2a9 9 0 0 1 18 0v2"/><path d="M5 13H4a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h3v-6H5Zm14 0h1a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-3v-6h2Z"/><path d="M17 20c-.8 1.3-2.2 2-5 2"/></svg><div class="direction-card-heading"><h3>Консультация инженера</h3></div><p>Описать задачу</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
    </div></section>

    <section class="faq-section container internal-section" aria-labelledby="buyers-faq-title"><div class="faq-intro"><h2 id="buyers-faq-title">Быстрые ответы</h2><p>Самые частые вопросы закупщика.</p><div class="faq-actions"><a class="button button-dark" href="/consultation/">Задать вопрос</a></div></div><?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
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

    <section class="internal-section container custom-size-card custom-size-card-split" aria-labelledby="requisites-title"><div class="custom-size-card-main"><h2 id="requisites-title">Реквизиты одной кнопкой</h2><p>Карточка предприятия в PDF для договора и внутреннего согласования.</p><a class="button button-primary" href="/consultation/"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"/><path d="m7.5 9.5 4.5 4.5 4.5-4.5"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg><span>Запросить карточку PDF</span></a><p class="custom-size-feedback" id="download-feedback" aria-live="polite"></p></div><div class="custom-size-card-side"><h3>Что внутри карточки</h3><ul><li>Реквизиты организации — ИНН, КПП, ОГРН</li><li>Банковские реквизиты для платежа</li><li>Юридический и фактический адрес</li></ul></div></section>

    <section class="buyers-section container" aria-labelledby="support-title"><div class="buyers-main"><h2 id="support-title">Не нашли нужное условие?</h2></div><div class="buyers-action"><p>Опишите вопрос по заказу или позвоните — направим к нужному специалисту.</p><a class="button button-dark" href="/consultation/">Обратиться в поддержку <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div></section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
