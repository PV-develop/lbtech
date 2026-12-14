<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$sectionId = lbtechCurrentSectionId($arResult);
if ($sectionId <= 0) {
    return;
}
$relatedQuestion = CIBlockElement::GetList([], [
    "IBLOCK_ID" => lbtechIblockId("faq"),
    "ACTIVE" => "Y",
    "PROPERTY_RELATED_SECTIONS" => $sectionId,
], false, ["nTopCount" => 1], ["ID"])->Fetch();
if (!$relatedQuestion) {
    return;
}
$description = $relatedDescription ?? "О моделях, совместимости и сроках поставки.";
?>
<section class="faq-section container internal-section" aria-labelledby="catalog-faq-title">
  <div class="faq-intro"><h2 id="catalog-faq-title">Вопросы и ответы</h2><p><?= htmlspecialcharsbx($description) ?></p><div class="faq-actions"><a class="button button-dark" href="/not-found-product/">Задать вопрос</a></div></div>
  <?php $GLOBALS["lbtechSectionFaqFilter"] = ["PROPERTY_RELATED_SECTIONS" => $sectionId]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("faq"),
      "NEWS_COUNT" => 5,
      "SORT_BY1" => "SORT",
      "SORT_ORDER1" => "ASC",
      "SORT_BY2" => "ID",
      "SORT_ORDER2" => "ASC",
      "FILTER_NAME" => "lbtechSectionFaqFilter",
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
