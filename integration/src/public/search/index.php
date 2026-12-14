<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-search");
$APPLICATION->SetPageProperty("robots", "noindex, nofollow");
$APPLICATION->SetTitle("Результаты поиска");
$APPLICATION->AddChainItem("Поиск", "/search/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
$APPLICATION->IncludeComponent("bitrix:search.page", "lbtech", [
    "RESTART" => "Y",
    "NO_WORD_LOGIC" => "Y",
    "USE_LANGUAGE_GUESS" => "Y",
    "CHECK_DATES" => "Y",
    "USE_SUGGEST" => "N",
    "SHOW_WHERE" => false,
    "SHOW_WHEN" => false,
    "SHOW_RATING" => "N",
    "PAGE_RESULT_COUNT" => 50,
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
]);
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
