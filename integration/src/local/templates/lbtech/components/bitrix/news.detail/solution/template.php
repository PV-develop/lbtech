<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
$heroTitle = $arResult["PROPERTIES"]["HERO_TITLE"]["VALUE"] ?: $arResult["NAME"];
$heroText = $arResult["PROPERTIES"]["HERO_TEXT"]["VALUE"] ?: $arResult["PREVIEW_TEXT"];
$image = $arResult["HERO_IMAGE_RESIZED"];
?>
<section class="about-section about-section-hero container" aria-labelledby="page-title"><figure class="about-photo"><?php if ($image): ?><img src="<?= htmlspecialcharsbx($image["src"]) ?>" alt="<?= htmlspecialcharsbx($heroTitle) ?>" width="<?= (int) $image["width"] ?>" height="<?= (int) $image["height"] ?>"><?php endif; ?></figure><div class="about-copy"><h1 id="page-title"><?= htmlspecialcharsbx($heroTitle) ?></h1><p><?= htmlspecialcharsbx($heroText) ?></p><a class="section-link" href="#request">Обсудить проект <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div></section>

<?php $tasks = $arResult["PROPERTIES"]["TASKS"]["VALUE"] ?? []; $taskNames = $arResult["PROPERTIES"]["TASKS"]["DESCRIPTION"] ?? []; ?>
<?php if ($tasks): ?>
<section class="internal-section container" aria-labelledby="tasks-title"><div class="section-heading"><div><h2 id="tasks-title">Типовые задачи</h2></div></div><div class="material-list">
  <?php foreach ($tasks as $index => $task): ?>
  <div class="material-item material-item-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><ellipse cx="12" cy="12" rx="4.5" ry="10" transform="rotate(45 12 12)"/><ellipse cx="12" cy="12" rx="4.5" ry="10" transform="rotate(-45 12 12)"/><circle cx="12" cy="12" r="1.5"/></svg><strong><?= htmlspecialcharsbx($taskNames[$index] ?? "Задача") ?></strong><span><?= htmlspecialcharsbx($task) ?></span></div>
  <?php endforeach; ?>
</div></section>
<?php endif; ?>

<?php
$sectionIds = array_values(array_filter(array_map("intval", $arResult["PROPERTIES"]["RELATED_SECTIONS"]["VALUE"] ?? [])));
if ($sectionIds):
?>
<section class="internal-section container" aria-labelledby="sections-title"><div class="section-heading"><div><h2 id="sections-title">Нужные разделы каталога</h2></div></div>
  <?php $GLOBALS["lbtechSolutionSectionsFilter"] = ["ID" => $sectionIds]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "home-directions", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("catalog"),
      "SECTION_ID" => 0,
      "TOP_DEPTH" => 1,
      "SECTION_FIELDS" => ["ID", "NAME", "CODE", "SORT", "PICTURE"],
      "SECTION_USER_FIELDS" => ["UF_HOME_FEATURED", "UF_HOME_IMAGE", "UF_ICON"],
      "FILTER_NAME" => "lbtechSolutionSectionsFilter",
      "COUNT_ELEMENTS" => "N",
      "CACHE_TYPE" => "A",
      "CACHE_TIME" => 3600,
      "CACHE_FILTER" => "Y",
      "CACHE_GROUPS" => "N",
      "DISPLAY_PANEL" => "Y",
      "ADD_SECTIONS_CHAIN" => "N",
      "SHOW_PARENT_NAME" => "N",
      "HIDE_SECTION_NAME" => "N",
  ], $component); ?>
</section>
<?php endif; ?>

<?php
$case = CIBlockElement::GetList([], ["IBLOCK_ID" => lbtechIblockId("solution_cases"), "ACTIVE" => "Y", "PROPERTY_SOLUTION" => $arResult["ID"]], false, ["nTopCount" => 1], ["ID"])->Fetch();
if ($case):
?>
<section class="internal-section container" aria-labelledby="case-title"><div class="section-heading"><div><h2 id="case-title">Пример проекта</h2></div></div>
  <?php $GLOBALS["lbtechSolutionCasesFilter"] = ["PROPERTY_SOLUTION" => $arResult["ID"]]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "solution-cases", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("solution_cases"),
      "NEWS_COUNT" => 10,
      "SORT_BY1" => "ID",
      "SORT_ORDER1" => "ASC",
      "FILTER_NAME" => "lbtechSolutionCasesFilter",
      "FIELD_CODE" => ["NAME"],
      "PROPERTY_CODE" => ["META", "TASK", "SOLUTION_TEXT", "RESULT", "IMAGE"],
      "DETAIL_URL" => "/solutions/",
      "SET_TITLE" => "N",
      "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
      "ADD_SECTIONS_CHAIN" => "N",
      "CACHE_TYPE" => "A",
      "CACHE_TIME" => 3600,
      "CACHE_FILTER" => "Y",
      "CACHE_GROUPS" => "N",
      "DISPLAY_PANEL" => "Y",
      "DISPLAY_TOP_PAGER" => "N",
      "DISPLAY_BOTTOM_PAGER" => "N",
      "CHECK_DATES" => "Y",
  ], $component); ?>
</section>
<?php endif; ?>

<?php if (trim((string) $arResult["DETAIL_TEXT"]) !== ""): ?>
<section class="internal-section container series-description" aria-labelledby="application-title"><div class="section-heading"><div><h2 id="application-title">Как оборудование решает задачу</h2></div></div><?= $arResult["DETAIL_TEXT"] ?></section>
<?php endif; ?>

<section class="request-section container" id="request" aria-labelledby="request-title"><div class="request-copy"><h2 id="request-title">Заявка на комплект</h2><p>Опишите задачу, приложите схему и укажите ограничения проекта.</p><div class="request-steps"><div><span>01</span><p>Инженер разберёт установку</p></div><div><span>02</span><p>Подготовим спецификацию и КП</p></div></div></div><form class="request-form" id="request-form" action="/local/ajax/request.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="source" value="<?= htmlspecialcharsbx(parse_url($APPLICATION->GetCurPage(), PHP_URL_PATH)) ?>"><input type="hidden" name="request_type" value="custom"><input type="text" name="company" tabindex="-1" autocomplete="off" hidden>
  <label class="upload-zone" id="upload-zone" for="spec-file"><input id="spec-file" name="spec_file" type="file" accept=".xls,.xlsx,.pdf"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/></svg><span><strong id="upload-title">Перетащите схему или спецификацию</strong><span id="file-name">.xls / .xlsx / .pdf</span></span></label>
  <label class="form-textarea-label"><textarea name="task" placeholder=" "></textarea><span>Описание задачи</span></label>
  <div class="form-fields"><label><input type="text" name="name" autocomplete="name" required placeholder=" "><span>Ваше имя</span></label><label><input type="text" name="contact" required placeholder=" "><span>Телефон или почта</span></label><label><input type="text" name="deadline" placeholder=" "><span>Желаемый срок</span></label></div>
  <label class="consent-field"><input type="checkbox" name="consent" required><span>Согласен на обработку персональных данных</span></label><button class="button button-primary" type="submit">Отправить задачу</button><p class="form-feedback" id="form-feedback" aria-live="polite"></p>
</form></section>
