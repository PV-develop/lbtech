<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
$APPLICATION->SetTitle("Каталог оптики и оптомеханики");
$APPLICATION->AddChainItem("Каталог", "/catalog/");
$APPLICATION->IncludeComponent("bitrix:catalog", "main", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("catalog"),
    "SEF_MODE" => "Y",
    "SEF_FOLDER" => "/catalog/",
    "SEF_URL_TEMPLATES" => [
        "sections" => "",
        "section" => "#SECTION_CODE_PATH#/",
        "element" => "#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
    ],
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "Y",
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "SET_TITLE" => "Y",
    "SET_BROWSER_TITLE" => "Y",
    "SET_META_KEYWORDS" => "Y",
    "SET_META_DESCRIPTION" => "Y",
    "SET_STATUS_404" => "Y",
    "SHOW_404" => "Y",
    "FILE_404" => "/404.php",
    "PRICE_CODE" => [],
    "USE_PRICE_COUNT" => "N",
    "SHOW_PRODUCTS_WITH_PRICE" => "N",
    "USE_FILTER" => "N",
    "SHOW_ALL_WO_SECTION" => "Y",
    "USE_COMPARE" => "N",
    "SHOW_TOP_ELEMENTS" => "N",
    "SECTION_COUNT_ELEMENTS" => "N",
    "SECTION_TOP_DEPTH" => 1,
    "SECTIONS_VIEW_MODE" => "LIST",
    "SECTIONS_SHOW_PARENT_NAME" => "N",
    "PAGE_ELEMENT_COUNT" => 20,
    "DISPLAY_TOP_PAGER" => "N",
    "DISPLAY_BOTTOM_PAGER" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "INCLUDE_SUBSECTIONS" => "Y",
    "BASKET_URL" => "/#request",
    "USE_MAIN_ELEMENT_SECTION" => "Y",
    "STRICT_SECTION_CHECK" => "N",
]);
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
