<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-requisites");
$APPLICATION->SetTitle("Реквизиты");
$APPLICATION->AddChainItem("Реквизиты", "/requisites/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Реквизиты</h1></div><p>Данные для договора, счёта и бухгалтерии. Актуальные значения предоставляет заказчик перед наполнением.</p></section>

    <section class="internal-section container" aria-labelledby="company-title"><div class="section-heading"><div><h2 id="company-title">Организация</h2></div></div><table class="specs-table requisites-table"><tbody><tr><th scope="row">Название</th><td>ООО «ЛБТЭК»</td></tr><tr><th scope="row">ИНН</th><td>Данные заказчика</td></tr><tr><th scope="row">КПП</th><td>Данные заказчика</td></tr><tr><th scope="row">ОГРН</th><td>Данные заказчика</td></tr><tr><th scope="row">Юридический адрес</th><td>Данные заказчика</td></tr><tr><th scope="row">Фактический адрес</th><td>Данные заказчика</td></tr></tbody></table></section>

    <section class="internal-section container custom-size-card custom-size-card-actions" aria-labelledby="actions-title"><h2 id="actions-title">Скопировать и скачать</h2><p>Используйте данные из таблицы или запросите актуальную карточку предприятия.</p><div class="kit-actions"><button class="button button-primary" id="copy-requisites" type="button">Скопировать всё</button><a class="button button-secondary" href="/consultation/">Запросить карточку PDF</a></div><p class="custom-size-feedback" id="requisites-feedback" aria-live="polite"></p><p class="custom-size-feedback" id="download-feedback" aria-live="polite"></p></section>

    <section class="internal-section container" aria-labelledby="bank-title"><div class="section-heading"><div><h2 id="bank-title">Банковские реквизиты</h2></div></div><table class="specs-table requisites-table"><tbody><tr><th scope="row">Банк</th><td>Данные заказчика</td></tr><tr><th scope="row">БИК</th><td>Данные заказчика</td></tr><tr><th scope="row">Расчётный счёт</th><td>Данные заказчика</td></tr><tr><th scope="row">Корреспондентский счёт</th><td>Данные заказчика</td></tr></tbody></table></section>

    <section class="internal-section container channel-section" aria-labelledby="accounting-title"><div class="channel-layout"><div class="channel-intro"><h2 id="accounting-title">Бухгалтерия</h2><p>Документы, сверки и вопросы по счетам.</p></div><div class="channel-grid"><a class="channel-card card-raised" href="mailto:info@lbtek.shop"><span class="task-route-step task-route-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><span class="channel-copy"><strong>info@lbtek.shop</strong><span>Документы и сверки</span></span></a><a class="channel-card card-raised" href="tel:+74951366368"><span class="task-route-step task-route-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span><span class="channel-copy"><strong>+7 (495) 136-63-68</strong><span>Телефон для бухгалтерии</span></span></a></div></div></section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
