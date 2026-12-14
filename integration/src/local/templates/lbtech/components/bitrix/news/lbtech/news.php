<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$APPLICATION->SetPageProperty("body_class", "page-inner page-knowledge");
$APPLICATION->SetTitle("База знаний");
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
?>
<section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">База знаний</h1></div><p>Статьи, инструкции, кейсы и сравнения об оптике, фотонике и подборе оборудования для лабораторных задач.</p></section>

<section class="catalog-search container" aria-label="Поиск по материалам"><form class="catalog-search-form" action="/search/" role="search"><input type="hidden" name="type" value="articles"><input type="search" name="q" placeholder="Найти статью, инструкцию или параметр" aria-label="Поиск по базе знаний"><button class="button button-primary" type="submit">Найти материал</button></form><div class="catalog-search-examples"><span>выбор линзы</span><span>покрытие 1064 нм</span><span>юстировка</span><span>числовая апертура</span></div></section>

<section class="internal-section container" aria-labelledby="rubrics-title"><div class="section-heading"><div><h2 id="rubrics-title">Рубрики</h2></div></div><div class="catalog-secondary">
  <?php
  $sections = CIBlockSection::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => $arParams["IBLOCK_ID"], "ACTIVE" => "Y"], false, ["ID", "CODE", "NAME"]);
  while ($section = $sections->Fetch()):
      $items = CIBlockElement::GetList([], ["IBLOCK_ID" => $arParams["IBLOCK_ID"], "SECTION_ID" => $section["ID"], "ACTIVE" => "Y"], false, false, ["ID"]);
      $count = $items->SelectedRowsCount();
      if (!$count) continue;
  ?>
  <a href="/knowledge/rubric/<?= htmlspecialcharsbx($section["CODE"]) ?>/"><svg class="catalog-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l3 3v15H6zM9 11h6M9 15h6"/></svg><span class="secondary-copy"><strong><?= htmlspecialcharsbx($section["NAME"]) ?></strong><small><?= $count ?> <?= lbtechPlural($count, "материал", "материала", "материалов") ?></small></span><span class="secondary-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
  <?php endwhile; ?>
</div></section>

<section class="internal-section container" aria-labelledby="featured-title"><div class="section-heading"><div><h2 id="featured-title">Материал недели</h2></div></div>
  <?php $GLOBALS["lbtechKnowledgeFeaturedFilter"] = ["CODE" => "kak-vybrat-linzu"]; ?>
  <?php $APPLICATION->IncludeComponent("bitrix:news.list", "featured", [
      "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
      "IBLOCK_ID" => $arParams["IBLOCK_ID"],
      "NEWS_COUNT" => 1,
      "FILTER_NAME" => "lbtechKnowledgeFeaturedFilter",
      "FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
      "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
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
  ], $component); ?>
</section>

<section class="internal-section container" aria-labelledby="latest-title"><div class="section-heading"><div><h2 id="latest-title">Последние материалы</h2></div><a class="section-link" href="/knowledge/rubric/guides/">Все материалы <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div>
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
  ], $component); ?>
</section>
<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/subscribe.php", "EDIT_TEMPLATE" => ""], false); ?>
