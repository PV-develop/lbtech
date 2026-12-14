<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-solutions");
$APPLICATION->SetTitle("Решения для задач");
$APPLICATION->AddChainItem("Решения", "/solutions/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
?>
<section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">Решения для задач</h1></div><p>Оптические и оптомеханические компоненты для исследований, производства и учебных лабораторий. Выберите направление решения.</p></section>
<section class="internal-section container" aria-label="Направления решений">
  <?php $GLOBALS["lbtechSolutionsFilter"] = ["UF_IS_SOLUTION" => 1]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "home-solutions", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("catalog"),
      "SECTION_ID" => 0,
      "TOP_DEPTH" => 1,
      "SECTION_FIELDS" => ["ID", "NAME", "CODE", "SORT"],
      "SECTION_USER_FIELDS" => ["UF_IS_SOLUTION", "UF_SOLUTION_IMAGE", "UF_SOLUTION_SORT", "UF_ICON"],
      "FILTER_NAME" => "lbtechSolutionsFilter",
      "COUNT_ELEMENTS" => "N",
      "SORT_BY1" => "UF_SOLUTION_SORT",
      "SORT_ORDER1" => "ASC",
      "CACHE_TYPE" => "A",
      "CACHE_TIME" => 3600,
      "CACHE_FILTER" => "Y",
      "CACHE_GROUPS" => "N",
      "DISPLAY_PANEL" => "Y",
      "ADD_SECTIONS_CHAIN" => "N",
      "SHOW_PARENT_NAME" => "N",
      "HIDE_SECTION_NAME" => "N",
  ]); ?>
</section>

<section class="internal-section container" aria-labelledby="cases-title"><div class="section-heading"><div><h2 id="cases-title">Кейсы</h2></div></div>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "solution-cases", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("solution_cases"),
      "NEWS_COUNT" => 10,
      "SORT_BY1" => "ID",
      "SORT_ORDER1" => "ASC",
      "FIELD_CODE" => ["NAME"],
      "PROPERTY_CODE" => ["META", "TASK", "SOLUTION_TEXT", "RESULT", "IMAGE"],
      "DETAIL_URL" => "/solutions/",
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

<section class="request-section container" aria-labelledby="request-title"><div class="request-copy"><h2 id="request-title">Заявка на подбор комплекта</h2><p>Опишите задачу, приложите схему и укажите желаемые сроки.</p><div class="request-steps"><div><span>01</span><p>Инженер разберёт задачу</p></div><div><span>02</span><p>Менеджер подготовит спецификацию и КП</p></div></div></div><form class="request-form" id="request-form" action="/local/ajax/request.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="source" value="/solutions/"><input type="hidden" name="request_type" value="custom"><input type="text" name="company" tabindex="-1" autocomplete="off" hidden>
  <label class="upload-zone" id="upload-zone" for="spec-file"><input id="spec-file" name="spec_file" type="file" accept=".xls,.xlsx,.pdf"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/></svg><span><strong id="upload-title">Перетащите схему или спецификацию</strong><span id="file-name">.xls / .xlsx / .pdf</span></span></label>
  <label class="form-textarea-label"><textarea name="task" placeholder=" "></textarea><span>Что нужно сделать</span></label>
  <div class="form-fields"><label><input type="text" name="name" autocomplete="name" required placeholder=" "><span>Ваше имя</span></label><label><input type="text" name="contact" required placeholder=" "><span>Телефон или почта</span></label><label><input type="text" name="deadline" placeholder=" "><span>Желаемый срок</span></label></div>
  <label class="consent-field"><input type="checkbox" name="consent" required><span>Согласен на обработку персональных данных</span></label><button class="button button-primary" type="submit">Отправить задачу</button><p class="form-feedback" id="form-feedback" aria-live="polite"></p>
</form></section>

<section class="faq-section container internal-section" aria-labelledby="solutions-faq-title"><div class="faq-intro"><h2 id="solutions-faq-title">Вопросы и ответы</h2><p>О сроках, гарантии и пусконаладке.</p><div class="faq-actions"><a class="button button-dark" href="#request-title">Задать вопрос</a></div></div>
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
