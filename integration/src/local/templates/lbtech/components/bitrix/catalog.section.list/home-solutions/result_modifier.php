<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

foreach ($arResult["SECTIONS"] as &$section) {
    $section["SOLUTION_PICTURE"] = null;
    $fileId = (int) ($section["UF_SOLUTION_IMAGE"] ?? 0);
    if ($fileId) {
        $resized = CFile::ResizeImageGet($fileId, ["width" => 800, "height" => 500], BX_RESIZE_IMAGE_PROPORTIONAL, true);
        if ($resized) {
            $section["SOLUTION_PICTURE"] = $resized;
        }
    }
}
unset($section);
if (defined("BX_COMP_MANAGED_CACHE")) {
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $arResult["ID"]);
}
