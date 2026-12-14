<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

foreach ($arResult["ITEMS"] as &$item) {
    if (!empty($item["PREVIEW_PICTURE"]["ID"])) {
        $resized = CFile::ResizeImageGet($item["PREVIEW_PICTURE"]["ID"], ["width" => 800, "height" => 600], BX_RESIZE_IMAGE_PROPORTIONAL, true);
        if ($resized) {
            $item["PREVIEW_PICTURE"]["SRC"] = $resized["src"];
            $item["PREVIEW_PICTURE"]["WIDTH"] = $resized["width"];
            $item["PREVIEW_PICTURE"]["HEIGHT"] = $resized["height"];
        }
    }
}
unset($item);

$elements = [];
foreach ($arResult["ITEMS"] as $key => $item) {
    $elements[$item["ID"]] = $item;
}
if ($elements) {
    CIBlockElement::GetPropertyValuesArray($elements, $arResult["ITEMS"][0]["IBLOCK_ID"], ["ID" => array_keys($elements)]);
    foreach ($arResult["ITEMS"] as $key => $item) {
        $arResult["ITEMS"][$key]["PROPERTIES"] = $elements[$item["ID"]]["PROPERTIES"] ?? [];
    }
}

if (defined("BX_COMP_MANAGED_CACHE")) {
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $arResult["ID"]);
}
