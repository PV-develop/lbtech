<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$sectionId = lbtechCurrentSectionId($arResult);
if ($sectionId <= 0) {
    return;
}
$relatedArticle = CIBlockElement::GetList([], [
    "IBLOCK_ID" => lbtechIblockId("publications"),
    "ACTIVE" => "Y",
    "PROPERTY_RELATED_SECTIONS" => $sectionId,
], false, ["nTopCount" => 1], ["ID"])->Fetch();
if (!$relatedArticle) {
    return;
}
$title = $relatedTitle ?? "Статьи по направлению";
?>
<section class="internal-section container" aria-labelledby="articles-title">
  <div class="section-heading"><div><h2 id="articles-title"><?= htmlspecialcharsbx($title) ?></h2></div><a class="section-link" href="/knowledge/">База знаний <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div>
  <?php $GLOBALS["lbtechSectionPublicationsFilter"] = ["PROPERTY_RELATED_SECTIONS" => $sectionId]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "home-articles", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("publications"),
      "NEWS_COUNT" => 3,
      "SORT_BY1" => "SORT",
      "SORT_ORDER1" => "ASC",
      "SORT_BY2" => "ID",
      "SORT_ORDER2" => "ASC",
      "FILTER_NAME" => "lbtechSectionPublicationsFilter",
      "FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE"],
      "PROPERTY_CODE" => ["FORMAT", "READ_TIME"],
      "DETAIL_URL" => "/knowledge/#ELEMENT_CODE#/",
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
      "HIDE_LINK_WHEN_NO_DETAIL" => "N",
      "CHECK_DATES" => "Y",
  ], $component); ?>
</section>
