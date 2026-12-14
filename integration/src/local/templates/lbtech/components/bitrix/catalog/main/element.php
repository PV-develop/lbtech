<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$currentElement = lbtechCurrentElement($arResult);
if ($currentElement) {
    $APPLICATION->SetTitle($currentElement["NAME"]);
    lbtechAddCatalogSectionChain((int) $currentElement["IBLOCK_SECTION_ID"]);
    $APPLICATION->AddChainItem($currentElement["NAME"], "");
}
$APPLICATION->SetPageProperty("body_class", "page-inner page-product");
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
if ($currentElement) {
    $APPLICATION->IncludeComponent("bitrix:catalog.element", "series", [
        "IBLOCK_TYPE" => "lbtech",
        "IBLOCK_ID" => lbtechIblockId("catalog"),
        "ELEMENT_ID" => $currentElement["ID"],
        "PROPERTY_CODE" => ["SERIES_CODE", "BRAND", "BENEFITS", "GALLERY"],
        "OFFERS_PROPERTY_CODE" => ["SEAT", "STANDARD", "THORLABS", "STOCK_TEXT"],
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => 3600,
        "CACHE_GROUPS" => "N",
        "DISPLAY_PANEL" => "Y",
        "ADD_SECTIONS_CHAIN" => "N",
        "ADD_ELEMENT_CHAIN" => "N",
        "SET_TITLE" => "N",
        "SET_BROWSER_TITLE" => "N",
        "SET_META_KEYWORDS" => "N",
        "SET_META_DESCRIPTION" => "N",
        "SHOW_SKU_DESCRIPTION" => "N",
        "USE_PRODUCT_QUANTITY" => "N",
        "PRICE_CODE" => [],
        "USE_PRICE_COUNT" => "N",
        "SHOW_PRODUCTS_WITH_PRICE" => "N",
        "BASKET_URL" => "/#request",
        "ACTION_VARIABLE" => "action",
        "PRODUCT_ID_VARIABLE" => "id",
    ]);
}
?>
