<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$heroTitle = $arResult["PROPERTIES"]["HERO_TITLE"]["VALUE"] ?: $arResult["NAME"];
$heroText = $arResult["PROPERTIES"]["HERO_TEXT"]["VALUE"] ?: $arResult["PREVIEW_TEXT"];
$image = $arResult["HERO_IMAGE_RESIZED"];
$isCustom = $arResult["CODE"] === "custom-optics";
?>
<section class="about-section about-section-hero container" aria-labelledby="page-title"><figure class="about-photo"><?php if ($image): ?><img src="<?= htmlspecialcharsbx($image["src"]) ?>" alt="<?= htmlspecialcharsbx($heroTitle) ?>" width="<?= (int) $image["width"] ?>" height="<?= (int) $image["height"] ?>"><?php endif; ?></figure><div class="about-copy"><h1 id="page-title"><?= htmlspecialcharsbx($heroTitle) ?></h1><p><?= htmlspecialcharsbx($heroText) ?></p><a class="section-link" href="#request">Обсудить проект <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div></section>

<?php $capabilities = $arResult["PROPERTIES"]["CAPABILITIES"]["VALUE"] ?? []; ?>
<?php if ($capabilities): ?>
<section class="internal-section container" aria-labelledby="capabilities-title"><div class="section-heading"><div><h2 id="capabilities-title">Что можем</h2><p class="capability-subtitle">Изготавливаем оптику по вашему чертежу — от единичного компонента до плановой серии.</p></div></div><div class="capability-grid">
  <?php foreach ($capabilities as $index => $capability):
      [$label, $value, $note] = array_pad(explode("|", $capability, 3), 3, "");
  ?>
  <article class="capability-card<?= $index === 0 ? " capability-card-dark" : "" ?><?= $index === count($capabilities) - 1 ? " capability-card-wide" : "" ?>"><span class="capability-label"><?= htmlspecialcharsbx($label) ?></span><strong class="capability-value capability-value-text"><?= htmlspecialcharsbx($value) ?></strong><p><?= htmlspecialcharsbx($note) ?></p></article>
  <?php endforeach; ?>
</div></section>
<?php endif; ?>

<section class="internal-section container" aria-labelledby="process-title"><div class="section-heading"><div><h2 id="process-title">Как проходит работа</h2></div></div><div class="process-grid"><article class="process-step"><span>01</span><h3>Исходные данные</h3><p>Проверяем чертёж, параметры и тираж.</p></article><article class="process-step"><span>02</span><h3>Техническая оценка</h3><p>Согласовываем допуски, покрытие и контроль.</p></article><article class="process-step"><span>03</span><h3>Производство</h3><p>Выполняем работу после согласования КП.</p></article><article class="process-step"><span>04</span><h3>Контроль</h3><p>Передаём партию и протокол измерений.</p></article></div></section>

<?php if ($isCustom): ?>
  <?php $formId = "drawing-form"; $requestTitle = "Загрузить чертёж"; $requestIntro = "Поддерживаем DWG, PDF и STEP. Ответим в течение одного рабочего дня."; $requestButton = "Отправить чертёж"; include __DIR__ . "/request-form.php"; ?>
<?php endif; ?>

<?php
$work = CIBlockElement::GetList([], ["IBLOCK_ID" => lbtechIblockId("service_works"), "ACTIVE" => "Y", "PROPERTY_SERVICE" => $arResult["ID"]], false, ["nTopCount" => 1], ["ID"])->Fetch();
if ($work):
?>
<section class="internal-section container" aria-labelledby="examples-title"><div class="section-heading"><div><h2 id="examples-title">Примеры работ</h2></div></div>
  <?php $GLOBALS["lbtechServiceWorksFilter"] = ["PROPERTY_SERVICE" => $arResult["ID"]]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "service-works", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("service_works"),
      "NEWS_COUNT" => 10,
      "SORT_BY1" => "ID",
      "SORT_ORDER1" => "ASC",
      "FILTER_NAME" => "lbtechServiceWorksFilter",
      "FIELD_CODE" => ["NAME"],
      "PROPERTY_CODE" => ["TEXT", "TERM", "IMAGE"],
      "DETAIL_URL" => "/services/",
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

<?php $qualityImages = array_values(array_filter(array_map("intval", is_array($arResult["PROPERTIES"]["QUALITY_IMAGES"]["VALUE"] ?? null) ? $arResult["PROPERTIES"]["QUALITY_IMAGES"]["VALUE"] : []))); $qualityBlanks = array_values(array_filter(array_map("intval", is_array($arResult["PROPERTIES"]["QUALITY_BLANKS"]["VALUE"] ?? null) ? $arResult["PROPERTIES"]["QUALITY_BLANKS"]["VALUE"] : []))); ?>
<?php if ($qualityImages): ?>
<section class="quality-section container internal-section" aria-labelledby="quality-title"><div class="quality-panel"><div class="quality-panel-intro"><h2 id="quality-title">Контроль качества</h2><p>До производства фиксируются контрольные параметры и метод проверки. Для каждой партии формируется протокол измерений.</p><a class="section-link" href="#request">Производство и контроль качества <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div><div class="quality-steps"><div><span>01</span><div><h3>План контроля</h3><p>Параметры, допуски и метод проверки согласуются до производства.</p></div></div><div><span>02</span><div><h3>Метрология</h3><p>Компоненты проходят измерения в согласованном объёме.</p></div></div><div><span>03</span><div><h3>Протокол партии</h3><p>Результаты контроля передаются вместе с изделиями.</p></div></div></div></div><figure class="quality-blank"><div class="quality-blank-slides" aria-live="polite"><?php foreach ($qualityBlanks as $index => $fileId): $file = CFile::GetFileArray($fileId); ?><img class="hero-slide<?= $index === 0 ? " is-active" : "" ?>" src="<?= htmlspecialcharsbx($file["SRC"]) ?>" alt="Бланк контроля качества ЛБТЭК" width="840" height="1240" loading="lazy"><?php endforeach; ?></div></figure><div class="quality-gallery hero-media" data-slide-sync=".quality-blank-slides" aria-label="Галерея метрологии и измерений"><div class="hero-slides" aria-live="polite"><?php foreach ($qualityImages as $index => $fileId): $file = CFile::GetFileArray($fileId); ?><img class="hero-slide<?= $index === 0 ? " is-active" : "" ?>" src="<?= htmlspecialcharsbx($file["SRC"]) ?>" alt="<?= htmlspecialcharsbx($file["DESCRIPTION"] ?: "Метрология и измерения") ?>" width="1600" height="1000" loading="lazy"><?php endforeach; ?></div><span class="quality-gallery-caption">Метрология и измерения</span><div class="hero-slider-controls" aria-label="Управление галереей"><button class="hero-slider-button" type="button" data-slide-direction="previous" aria-label="Предыдущее изображение"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg></button><button class="hero-slider-button" type="button" data-slide-direction="next" aria-label="Следующее изображение"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></button></div></div></section>
<?php endif; ?>

<?php if (trim((string) $arResult["DETAIL_TEXT"]) !== ""): ?>
<section class="internal-section container series-description" aria-labelledby="about-service-title"><div class="section-heading"><div><h2 id="about-service-title">Об услуге</h2></div></div><?= $arResult["DETAIL_TEXT"] ?></section>
<?php endif; ?>

<?php
$question = CIBlockElement::GetList([], ["IBLOCK_ID" => lbtechIblockId("faq"), "ACTIVE" => "Y", "PROPERTY_RELATED_SERVICES" => $arResult["ID"]], false, ["nTopCount" => 1], ["ID"])->Fetch();
if ($question):
?>
<section class="faq-section container internal-section" aria-labelledby="service-faq-title"><div class="faq-intro"><h2 id="service-faq-title">Вопросы и ответы</h2><p>О сроках, тираже и точности.</p><div class="faq-actions"><a class="button button-dark" href="#request">Задать вопрос</a></div></div>
  <?php $GLOBALS["lbtechServiceFaqFilter"] = ["PROPERTY_RELATED_SERVICES" => $arResult["ID"]]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("faq"),
      "NEWS_COUNT" => 5,
      "SORT_BY1" => "SORT",
      "SORT_ORDER1" => "ASC",
      "SORT_BY2" => "ID",
      "SORT_ORDER2" => "ASC",
      "FILTER_NAME" => "lbtechServiceFaqFilter",
      "FIELD_CODE" => ["NAME", "PREVIEW_TEXT"],
      "DETAIL_URL" => "/knowledge/",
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
      "DISPLAY_DATE" => "N",
      "CHECK_DATES" => "Y",
  ], $component); ?>
</section>
<?php endif; ?>

<?php $formId = "request-form"; $requestTitle = "Заявка на изготовление"; $requestIntro = "Приложите чертёж и укажите параметры, тираж и контакт для ответа."; $requestButton = "Отправить заявку"; include __DIR__ . "/request-form.php"; ?>
