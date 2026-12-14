<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$arResult["HERO_IMAGE_RESIZED"] = null;
$imageId = (int) ($arResult["PROPERTIES"]["HERO_IMAGE"]["VALUE"] ?? 0);
if ($imageId) {
    $arResult["HERO_IMAGE_RESIZED"] = CFile::ResizeImageGet($imageId, ["width" => 1280, "height" => 853], BX_RESIZE_IMAGE_PROPORTIONAL, true);
}
if (defined("BX_COMP_MANAGED_CACHE")) {
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $arResult["IBLOCK_ID"]);
}
