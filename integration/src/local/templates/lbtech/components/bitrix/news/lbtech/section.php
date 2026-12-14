<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$sectionCode = (string) $arResult["VARIABLES"]["SECTION_CODE"];
$section = CIBlockSection::GetList([], ["IBLOCK_ID" => $arParams["IBLOCK_ID"], "CODE" => $sectionCode, "ACTIVE" => "Y"], false, ["ID", "CODE", "NAME", "DESCRIPTION"])->Fetch();
if (!$section) {
    CHTTP::SetStatus("404 Not Found");
    require $_SERVER["DOCUMENT_ROOT"] . "/404.php";
    die();
}
$sectionId = (int) $section["ID"];
$APPLICATION->SetPageProperty("body_class", "page-inner page-knowledge-rubric");
$APPLICATION->SetTitle($section["NAME"]);
$APPLICATION->AddChainItem($section["NAME"], "/knowledge/rubric/" . $section["CODE"] . "/");
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
$items = CIBlockElement::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => $arParams["IBLOCK_ID"], "SECTION_ID" => $sectionId, "ACTIVE" => "Y"], false, false, ["ID", "PROPERTY_TOPIC"]);
$count = $items->SelectedRowsCount();
$topics = [];
while ($item = $items->Fetch()) {
    $topic = (string) $item["PROPERTY_TOPIC_VALUE"];
    if ($topic !== "") {
        $topics[$topic] = $topic === "lenses" ? "Линзы" : ($topic === "mechanics" ? "Оптомеханика" : "Оптика");
    }
}
?>
<section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title"><?= htmlspecialcharsbx($section["NAME"]) ?></h1></div><p><?= $section["DESCRIPTION"] ? htmlspecialcharsbx($section["DESCRIPTION"]) : "Инженерные разборы и практические материалы об оптических компонентах и системах." ?></p></section>

<section class="internal-section container" aria-labelledby="articles-title"><div class="section-heading"><div><h2 id="articles-title">Материалы рубрики</h2></div></div>
  <div class="filter-row"><div class="parameter-filters" aria-label="Фильтр по теме"><button class="parameter-filter" type="button" data-article-filter="all" aria-pressed="true">Все темы</button><?php foreach ($topics as $code => $name): ?><button class="parameter-filter" type="button" data-article-filter="<?= htmlspecialcharsbx($code) ?>" aria-pressed="false"><?= htmlspecialcharsbx($name) ?></button><?php endforeach; ?></div><p class="filter-result-meta" id="article-filter-meta" aria-live="polite">Показано материалов: <?= $count ?></p></div>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "", [
      "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
      "IBLOCK_ID" => $arParams["IBLOCK_ID"],
      "NEWS_COUNT" => $arParams["NEWS_COUNT"],
      "SORT_BY1" => $arParams["SORT_BY1"],
      "SORT_ORDER1" => $arParams["SORT_ORDER1"],
      "SORT_BY2" => $arParams["SORT_BY2"],
      "SORT_ORDER2" => $arParams["SORT_ORDER2"],
      "FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
      "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
      "PARENT_SECTION" => $sectionId,
      "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["detail"],
      "SET_TITLE" => "N",
      "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
      "ADD_SECTIONS_CHAIN" => "N",
      "CACHE_TYPE" => $arParams["CACHE_TYPE"],
      "CACHE_TIME" => $arParams["CACHE_TIME"],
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
  <nav class="pagination" aria-label="Страницы рубрики" hidden></nav>
</section>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/subscribe.php", "EDIT_TEMPLATE" => ""], false); ?>
