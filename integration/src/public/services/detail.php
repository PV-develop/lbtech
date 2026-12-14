<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
$code = preg_replace("/[^a-z0-9-]/", "", (string) ($_GET["ELEMENT_CODE"] ?? ""));
if ($code === "") {
    CHTTP::SetStatus("404 Not Found");
    require $_SERVER["DOCUMENT_ROOT"] . "/404.php";
    die();
}
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-service");
$APPLICATION->AddChainItem("Главная", "/");
$APPLICATION->AddChainItem("Услуги", "/services/");
Bitrix\Main\Loader::includeModule("iblock");
$element = CIBlockElement::GetList([], ["IBLOCK_ID" => lbtechIblockId("services"), "CODE" => $code, "ACTIVE" => "Y"], false, false, ["ID", "NAME"])->Fetch();
if ($element) {
    $APPLICATION->AddChainItem($element["NAME"], "");
}
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
$APPLICATION->IncludeComponent("bitrix:news.detail", "service", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("services"),
    "ELEMENT_CODE" => $code,
    "FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "DETAIL_TEXT"],
    "PROPERTY_CODE" => ["HERO_TITLE", "HERO_TEXT", "HERO_IMAGE", "CAPABILITIES", "QUALITY_IMAGES", "QUALITY_BLANKS"],
    "SET_TITLE" => "Y",
    "SET_BROWSER_TITLE" => "Y",
    "SET_META_KEYWORDS" => "Y",
    "SET_META_DESCRIPTION" => "Y",
    "SET_STATUS_404" => "Y",
    "SHOW_404" => "Y",
    "FILE_404" => "/404.php",
    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
    "ADD_SECTIONS_CHAIN" => "N",
    "ADD_ELEMENT_CHAIN" => "N",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "CHECK_DATES" => "Y",
]);
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
