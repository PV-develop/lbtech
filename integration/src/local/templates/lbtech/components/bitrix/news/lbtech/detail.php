<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$currentElement = CIBlockElement::GetList([], [
    "IBLOCK_ID" => $arParams["IBLOCK_ID"],
    "CODE" => $arResult["VARIABLES"]["ELEMENT_CODE"],
    "ACTIVE" => "Y",
], false, ["nTopCount" => 1], ["ID", "NAME", "IBLOCK_SECTION_ID"])->Fetch();
if ($currentElement) {
    $section = CIBlockSection::GetList([], ["IBLOCK_ID" => $arParams["IBLOCK_ID"], "ID" => $currentElement["IBLOCK_SECTION_ID"]], false, ["CODE", "NAME"])->Fetch();
    if ($section) {
        $APPLICATION->AddChainItem($section["NAME"], "/knowledge/rubric/" . $section["CODE"] . "/");
    }
    $APPLICATION->AddChainItem($currentElement["NAME"], "");
}
$APPLICATION->SetPageProperty("body_class", "page-inner page-article");
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
$elementId = $APPLICATION->IncludeComponent("bitrix:news.detail", "", [
    "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
    "IBLOCK_ID" => $arParams["IBLOCK_ID"],
    "FIELD_CODE" => $arParams["DETAIL_FIELD_CODE"],
    "PROPERTY_CODE" => $arParams["DETAIL_PROPERTY_CODE"],
    "ELEMENT_CODE" => $arResult["VARIABLES"]["ELEMENT_CODE"],
    "ELEMENT_ID" => $arResult["VARIABLES"]["ELEMENT_ID"],
    "SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
    "SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
    "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["detail"],
    "SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
    "IBLOCK_URL" => "/knowledge/",
    "DISPLAY_DATE" => "Y",
    "DISPLAY_NAME" => "Y",
    "DISPLAY_PICTURE" => "Y",
    "DISPLAY_PREVIEW_TEXT" => "Y",
    "SET_TITLE" => $arParams["SET_TITLE"],
    "SET_BROWSER_TITLE" => $arParams["SET_BROWSER_TITLE"],
    "SET_META_KEYWORDS" => $arParams["SET_META_KEYWORDS"],
    "SET_META_DESCRIPTION" => $arParams["SET_META_DESCRIPTION"],
    "SET_STATUS_404" => $arParams["SET_STATUS_404"],
    "SHOW_404" => $arParams["SHOW_404"],
    "FILE_404" => $arParams["FILE_404"],
    "SET_CANONICAL_URL" => $arParams["DETAIL_SET_CANONICAL_URL"],
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "ADD_ELEMENT_CHAIN" => "N",
    "ACTIVE_DATE_FORMAT" => "d.m.Y",
    "CACHE_TYPE" => $arParams["CACHE_TYPE"],
    "CACHE_TIME" => $arParams["CACHE_TIME"],
    "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
    "DISPLAY_PANEL" => $arParams["DISPLAY_PANEL"],
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
    "CHECK_DATES" => "Y",
    "STRICT_SECTION_CHECK" => "N",
], $component);
if (!$elementId) {
    return;
}
$relatedSeriesIds = [];
$propertyRows = CIBlockElement::GetProperty($arParams["IBLOCK_ID"], $elementId, "SORT", "ASC", ["CODE" => "RELATED_SERIES"]);
while ($property = $propertyRows->Fetch()) {
    if ((int) $property["VALUE"]) {
        $relatedSeriesIds[] = (int) $property["VALUE"];
    }
}
if ($relatedSeriesIds):
?>
<section class="internal-section container" aria-labelledby="products-title"><div class="section-heading"><div><h2 id="products-title">Товары из статьи</h2></div><div class="series-slider-controls" aria-label="Управление слайдером товаров из статьи"><button class="hero-slider-button" type="button" data-series-direction="previous" aria-label="Предыдущие товары" aria-controls="series-grid" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg><button class="hero-slider-button" type="button" data-series-direction="next" aria-label="Следующие товары" aria-controls="series-grid"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></button></div></div>
  <?php $GLOBALS["lbtechArticleSeriesFilter"] = ["ID" => $relatedSeriesIds]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:catalog.section", "home-popular", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("catalog"),
      "SECTION_ID" => 0,
      "FILTER_NAME" => "lbtechArticleSeriesFilter",
      "PROPERTY_CODE" => ["AVAILABILITY"],
      "PAGE_ELEMENT_COUNT" => 100,
      "SORT_BY1" => "SORT",
      "SORT_ORDER1" => "ASC",
      "CACHE_TYPE" => "A",
      "CACHE_TIME" => 3600,
      "CACHE_FILTER" => "Y",
      "CACHE_GROUPS" => "N",
      "DISPLAY_PANEL" => "Y",
      "DISPLAY_TOP_PAGER" => "N",
      "DISPLAY_BOTTOM_PAGER" => "N",
      "GRID_ID" => "series-grid",
      "ARIA_LABEL" => "Товары из статьи",
      "SLIDER" => "Y",
  ], $component); ?>
</section>
<?php
endif;
$faqIds = [];
$faqItems = CIBlockElement::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => lbtechIblockId("faq"), "ACTIVE" => "Y", "PROPERTY_RELATED_PUBLICATIONS" => $elementId], false, false, ["ID"]);
while ($faq = $faqItems->Fetch()) {
    $faqIds[] = (int) $faq["ID"];
}
if ($faqIds):
?>
<section class="faq-section container internal-section" aria-labelledby="article-faq-title"><div class="faq-intro"><h2 id="article-faq-title">Вопросы к статье</h2><p>Короткие ответы по выбору и совместимости.</p><div class="faq-actions"><a class="button button-dark" href="/#request">Задать вопрос</a></div></div>
  <?php $GLOBALS["lbtechArticleFaqFilter"] = ["ID" => $faqIds]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
      "IBLOCK_TYPE" => "lbtech",
      "IBLOCK_ID" => lbtechIblockId("faq"),
      "NEWS_COUNT" => 5,
      "SORT_BY1" => "SORT",
      "SORT_ORDER1" => "ASC",
      "FILTER_NAME" => "lbtechArticleFaqFilter",
      "FIELD_CODE" => ["NAME", "PREVIEW_TEXT"],
      "DETAIL_URL" => "/#knowledge",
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
<?php if ($currentElement["IBLOCK_SECTION_ID"]): ?>
<section class="internal-section container" aria-labelledby="related-title"><div class="section-heading"><div><h2 id="related-title">Похожие материалы</h2></div><a class="section-link" href="/knowledge/rubric/guides/">Все материалы <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div>
  <?php $GLOBALS["lbtechRelatedArticlesFilter"] = ["!ID" => $elementId]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "", [
      "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
      "IBLOCK_ID" => $arParams["IBLOCK_ID"],
      "NEWS_COUNT" => 3,
      "SORT_BY1" => "SORT",
      "SORT_ORDER1" => "ASC",
      "SORT_BY2" => "ID",
      "SORT_ORDER2" => "ASC",
      "FILTER_NAME" => "lbtechRelatedArticlesFilter",
      "FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
      "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
      "PARENT_SECTION" => (int) $currentElement["IBLOCK_SECTION_ID"],
      "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["detail"],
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
      "STRICT_SECTION_CHECK" => "N",
  ], $component); ?>
</section>
<?php endif; ?>
