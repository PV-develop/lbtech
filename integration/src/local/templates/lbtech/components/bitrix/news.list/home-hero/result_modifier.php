<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

foreach ($arResult["ITEMS"] as $key => &$item) {
    if (empty($item["PREVIEW_PICTURE"]["ID"])) {
        unset($arResult["ITEMS"][$key]);
        continue;
    }
    $resized = CFile::ResizeImageGet($item["PREVIEW_PICTURE"]["ID"], ["width" => 1600, "height" => 1200], BX_RESIZE_IMAGE_PROPORTIONAL, true);
    if ($resized) {
        $item["PREVIEW_PICTURE"]["SRC"] = $resized["src"];
        $item["PREVIEW_PICTURE"]["WIDTH"] = $resized["width"];
        $item["PREVIEW_PICTURE"]["HEIGHT"] = $resized["height"];
    }
}
unset($item);
$arResult["ITEMS"] = array_values($arResult["ITEMS"]);

if (defined("BX_COMP_MANAGED_CACHE")) {
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $arResult["ID"]);
}
