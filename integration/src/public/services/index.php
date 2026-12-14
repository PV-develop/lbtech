<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-services");
$APPLICATION->SetTitle("Изготовим, соберём, оснастим");
$APPLICATION->AddChainItem("Услуги", "/services/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
?>
<section class="about-section about-section-hero container" aria-labelledby="page-title"><figure class="about-photo"><img src="<?= SITE_TEMPLATE_PATH ?>/images/hero-optical-bench.jpg" alt="Сборка оптической установки в лаборатории" width="1920" height="1294"></figure><div class="about-copy"><h1 id="page-title">Изготовим, соберём, оснастим</h1><p>Изготовление оптики по чертежу, сборка и юстировка схем, оснащение лабораторий под ключ.</p><a class="section-link" href="#request">Отправить чертёж <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div></section>

<section class="internal-section container" aria-labelledby="services-title"><div class="section-heading"><div><h2 id="services-title">Наши услуги</h2></div></div>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "home-services", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("services"),
      "NEWS_COUNT" => 10,
      "SORT_BY1" => "SORT",
      "SORT_ORDER1" => "ASC",
      "SORT_BY2" => "ID",
      "SORT_ORDER2" => "ASC",
      "FIELD_CODE" => ["NAME", "PREVIEW_TEXT"],
      "PROPERTY_CODE" => ["HERO_IMAGE"],
      "DETAIL_URL" => "/services/#ELEMENT_CODE#/",
      "SET_TITLE" => "N",
      "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
      "ADD_SECTIONS_CHAIN" => "N",
      "CACHE_TYPE" => "A",
      "CACHE_TIME" => 3600,
      "CACHE_GROUPS" => "N",
      "DISPLAY_PANEL" => "Y",
      "DISPLAY_TOP_PAGER" => "N",
      "DISPLAY_BOTTOM_PAGER" => "N",
      "CHECK_DATES" => "Y",
  ]); ?>
</section>

<section class="internal-section container" aria-labelledby="process-title"><div class="section-heading"><div><h2 id="process-title">Как проходит работа</h2></div></div><div class="process-grid"><article class="process-step"><span>01</span><h3>Заявка</h3><p>Получаем чертёж, схему или описание задачи.</p></article><article class="process-step"><span>02</span><h3>Оценка</h3><p>Инженер проверяет параметры и возможные ограничения.</p></article><article class="process-step"><span>03</span><h3>Согласование</h3><p>Фиксируем состав работ, стоимость и срок в КП.</p></article><article class="process-step"><span>04</span><h3>Результат</h3><p>Выполняем работу и передаём документы и протоколы.</p></article></div></section>

<section class="internal-section container" aria-labelledby="examples-title"><div class="section-heading"><div><h2 id="examples-title">Примеры работ</h2></div></div>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "service-works", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("service_works"),
      "NEWS_COUNT" => 10,
      "SORT_BY1" => "ID",
      "SORT_ORDER1" => "ASC",
      "FIELD_CODE" => ["NAME"],
      "PROPERTY_CODE" => ["TEXT", "TERM", "IMAGE"],
      "DETAIL_URL" => "/services/",
      "SET_TITLE" => "N",
      "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
      "ADD_SECTIONS_CHAIN" => "N",
      "CACHE_TYPE" => "A",
      "CACHE_TIME" => 3600,
      "CACHE_GROUPS" => "N",
      "DISPLAY_PANEL" => "Y",
      "DISPLAY_TOP_PAGER" => "N",
      "DISPLAY_BOTTOM_PAGER" => "N",
      "CHECK_DATES" => "Y",
  ]); ?>
</section>

<section class="request-section container" id="request" aria-labelledby="request-title"><div class="request-copy"><h2 id="request-title">Загрузить чертёж</h2><p>Поддерживаем DWG, PDF и STEP. Ответим в течение одного рабочего дня.</p><div class="request-steps"><div><span>01</span><p>Проверим исходные данные</p></div><div><span>02</span><p>Подготовим расчёт или вопросы</p></div></div></div><form class="request-form" id="request-form" action="/local/ajax/request.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="source" value="/services/"><input type="hidden" name="request_type" value="custom"><input type="text" name="company" tabindex="-1" autocomplete="off" hidden>
  <label class="upload-zone" id="upload-zone" for="spec-file"><input id="spec-file" name="spec_file" type="file" accept=".dwg,.pdf,.step,.stp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 15v4a1 1 0 0 0 1-1v-4"/></svg><span><strong id="upload-title">Перетащите чертёж или выберите файл</strong><span id="file-name">.dwg / .pdf / .step</span></span></label>
  <div class="form-fields"><label><input type="text" name="name" autocomplete="name" required placeholder=" "><span>Ваше имя</span></label><label><input type="text" name="contact" required placeholder=" "><span>Телефон или почта</span></label></div>
  <label class="consent-field"><input type="checkbox" name="consent" required><span>Согласен на обработку персональных данных</span></label><button class="button button-primary" type="submit">Отправить чертёж</button><p class="form-feedback" id="form-feedback" aria-live="polite"></p>
</form></section>

<section class="internal-section container series-description" aria-labelledby="about-services-title"><div class="section-heading"><div><h2 id="about-services-title">Производство и инженерные компетенции</h2></div></div><p>Работаем не только как поставщик каталожных позиций. Инженер разбирает задачу целиком: проверяет оптические параметры, механическую совместимость, условия работы и необходимые документы.</p><p>Для заказных работ заранее фиксируются исходные данные, контрольные параметры и порядок приёмки. Стоимость и срок подтверждаются в коммерческом предложении.</p></section>

<section class="faq-section container internal-section" aria-labelledby="services-faq-title"><div class="faq-intro"><h2 id="services-faq-title">Вопросы и ответы</h2><p>О тираже, сроках и точности.</p><div class="faq-actions"><a class="button button-dark" href="#request">Задать вопрос</a></div></div>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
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
  ]); ?>
</section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"; ?>
