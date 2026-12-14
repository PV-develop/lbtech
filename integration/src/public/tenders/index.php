<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-tenders");
$APPLICATION->SetTitle("223-ФЗ и 44-ФЗ");
$APPLICATION->AddChainItem("223-ФЗ и 44-ФЗ", "/tenders/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Поставки по 223-ФЗ и 44-ФЗ</h1></div><p>Спецификация, коммерческое предложение и документы для закупки оптического оборудования.</p></section>

    <section class="stats-section stats-focus container internal-section" aria-labelledby="experience-title"><div class="stats-heading"><h2 id="experience-title">Опыт участия в закупках</h2></div><div class="stats-grid"><div class="stat-item"><strong>120+</strong><p>контрактов и согласованных спецификаций</p></div><div class="stat-item"><strong>200+</strong><p>университетов, институтов и организаций</p></div><div class="stat-item"><strong>100%</strong><p>документов проверяются до отправки</p></div></div></section>

    <section class="internal-section container" aria-labelledby="documents-title"><div class="section-heading"><div><h2 id="documents-title">Документы для тендера</h2></div></div><ul class="document-list document-list-files"><li><div class="doc-file"><span class="doc-file-body"><span class="doc-file-name">Коммерческое предложение и спецификация</span><span class="doc-file-meta">По заявке</span></span></div></li><li><div class="doc-file"><span class="doc-file-body"><span class="doc-file-name">Сертификаты и декларации</span><span class="doc-file-meta">По модели</span></span></div></li><li><div class="doc-file"><span class="doc-file-body"><span class="doc-file-name">Карточка предприятия и реквизиты</span><span class="doc-file-meta">По заявке</span></span></div></li><li><div class="doc-file"><span class="doc-file-body"><span class="doc-file-name">Техническая документация</span><span class="doc-file-meta">Язык оригинала</span></span></div></li></ul></section>

    <section class="catalog-search catalog-search-panel container" aria-labelledby="analog-title"><h2 id="analog-title">Аналог импортной позиции</h2><p class="filter-result-meta">Введите артикул Thorlabs — покажем возможное соответствие для проверки инженером.</p><form class="catalog-search-form" action="/search/" method="get"><input type="search" name="q" required placeholder="Например, LA1131-B" aria-label="Артикул Thorlabs"><button class="button button-primary" type="submit">Сравнить</button></form></section>

    <section class="request-section container" id="request" aria-labelledby="request-title"><div class="request-copy"><h2 id="request-title">Заявка на КП</h2><p>Приложите спецификацию .xls и укажите условия закупки.</p><div class="request-steps"><div><span>01</span><p>Проверим позиции и документы</p></div><div><span>02</span><p>Пришлём КП для согласования</p></div></div></div><form class="request-form" id="request-form" action="/local/ajax/request.php" method="post" enctype="multipart/form-data"><input type="hidden" name="source" value="/tenders/"><input type="hidden" name="request_type" value="tender"><input type="text" name="company" tabindex="-1" autocomplete="off" hidden><label class="upload-zone" id="upload-zone" for="spec-file"><input id="spec-file" name="spec_file" type="file" accept=".xls,.xlsx,.pdf"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/></svg><span><strong id="upload-title">Спецификация или техническое задание</strong><span id="file-name">.xls / .xlsx / .pdf</span></span></label><label class="form-textarea-label"><textarea name="task" placeholder=" "></textarea><span>Условия закупки</span></label><div class="form-fields"><label><input type="text" name="name" autocomplete="name" required placeholder=" "><span>Ваше имя</span></label><label><input type="text" name="contact" required placeholder=" "><span>Телефон или почта</span></label></div><label class="consent-field"><input type="checkbox" name="consent" required><span>Согласен на обработку персональных данных</span></label><button class="button button-primary" type="submit">Запросить КП</button><p class="form-feedback" id="form-feedback" aria-live="polite"></p></form></section>

    <section class="internal-section container channel-section" aria-labelledby="department-title"><div class="channel-layout"><div class="channel-intro"><h2 id="department-title">Тендерный отдел</h2><p>Поможем с документами, спецификацией и условиями закупки.</p></div><div class="channel-grid"><a class="channel-card card-raised" href="tel:+74951366368"><span class="task-route-step task-route-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span><span class="channel-copy"><strong>+7 (495) 136-63-68</strong><span>Позвонить по вопросам закупки</span></span></a><a class="channel-card card-raised" href="mailto:info@lbtek.shop"><span class="task-route-step task-route-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><span class="channel-copy"><strong>info@lbtek.shop</strong><span>Отправить документы</span></span></a></div></div></section>

    <section class="faq-section container internal-section" aria-labelledby="tenders-faq-title"><div class="faq-intro"><h2 id="tenders-faq-title">Вопросы и ответы</h2><p>О КП, документах и замене импортных позиций.</p><div class="faq-actions"><a class="button button-dark" href="#request">Задать вопрос</a></div></div><?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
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
