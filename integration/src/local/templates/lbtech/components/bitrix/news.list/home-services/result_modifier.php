<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
foreach ($arResult["ITEMS"] as &$item) {
    $imageId = (int) ($item["PROPERTIES"]["HERO_IMAGE"]["VALUE"] ?? 0);
    $item["SERVICE_IMAGE"] = $imageId ? CFile::ResizeImageGet($imageId, ["width" => 1000, "height" => 600], BX_RESIZE_IMAGE_PROPORTIONAL, true) : null;
}
unset($item);
if (defined("BX_COMP_MANAGED_CACHE")) {
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $arResult["ID"]);
}
