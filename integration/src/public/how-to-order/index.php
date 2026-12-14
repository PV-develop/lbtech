<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-how-to-order");
$APPLICATION->SetTitle("Как оформить заказ");
$APPLICATION->AddChainItem("Как оформить заказ", "/how-to-order/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Как оформить заказ</h1></div><p>От выбора позиций до счёта и отгрузки — без регистрации и онлайн-оплаты.</p></section>

    <section class="internal-section container" aria-labelledby="process-title"><div class="section-heading"><div><h2 id="process-title">4 шага заказа</h2></div></div><div class="process-grid"><article class="process-step"><span>01</span><h3>Корзина</h3><p>Добавьте модели и укажите количество.</p></article><article class="process-step"><span>02</span><h3>Заявка</h3><p>Передайте контакт и условия закупки.</p></article><article class="process-step"><span>03</span><h3>Счёт менеджера</h3><p>Получите подтверждённые цену и срок.</p></article><article class="process-step"><span>04</span><h3>Оплата и отгрузка</h3><p>Оплатите счёт и согласуйте получение.</p></article></div></section>

    <section class="internal-section container" aria-labelledby="registration-title"><div class="article-lead"><div class="article-lead-side"><h2 class="article-lead-title" id="registration-title">Без регистрации</h2></div><div class="article-lead-steps"><div class="article-lead-step"><p>Аккаунт и пароль не нужны. Для заявки требуются только контактные данные и сведения, необходимые менеджеру для счёта или КП.</p></div></div></div></section>

    <section class="internal-section container" aria-labelledby="ways-title"><div class="section-heading"><div><h2 id="ways-title">Три способа заказать</h2></div></div><div class="directions-grid directions-grid-auto"><a class="direction-card direction-card-nav" href="/catalog/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg><div class="direction-card-heading"><h3>Через корзину</h3></div><p>Выберите модели в таблице серии и добавьте их в заявку.</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a><a class="direction-card direction-card-nav" href="/consultation/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg><div class="direction-card-heading"><h3>Списком артикулов</h3></div><p>Передайте список своих артикулов, включая Thorlabs.</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a><a class="direction-card direction-card-nav" href="/consultation/"><svg class="direction-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M12 18v-6"/><path d="m15 15-3-3-3 3"/></svg><div class="direction-card-heading"><h3>Файлом спецификации</h3></div><p>Приложите готовую спецификацию к заявке.</p><span class="card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a></div></section>

    <section class="internal-section container" aria-labelledby="after-title"><div class="conditions-band"><h2 id="after-title">Что после заявки</h2><div class="conditions-band-grid conditions-band-grid-four"><div class="conditions-band-item"><span class="conditions-band-step">01</span><strong>Проверка</strong><span>Менеджер проверяет позиции и количество.</span></div><div class="conditions-band-item"><span class="conditions-band-step">02</span><strong>Уточнение</strong><span>При необходимости задаёт вопросы по параметрам и закупке.</span></div><div class="conditions-band-item"><span class="conditions-band-step">03</span><strong>Документ</strong><span>Отправляет счёт или КП с ценой и сроком.</span></div><div class="conditions-band-item"><span class="conditions-band-step">04</span><strong>Согласование</strong><span>После подтверждения фиксирует поставку.</span></div></div></div></section>

    <section class="faq-section container internal-section" aria-labelledby="order-faq-title"><div class="faq-intro"><h2 id="order-faq-title">Вопросы и ответы</h2><p>О заказе без регистрации.</p><div class="faq-actions"><a class="button button-dark" href="/consultation/">Задать вопрос</a></div></div><?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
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
