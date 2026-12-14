<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$strReturn = '<nav class="breadcrumbs container" aria-label="Хлебные крошки"><ol>';
$lastIndex = count($arResult) - 1;
foreach ($arResult as $index => $item) {
    $strReturn .= '<li>';
    if (!empty($item["LINK"]) && $index !== $lastIndex) {
        $strReturn .= '<a href="' . htmlspecialcharsbx($item["LINK"]) . '">' . htmlspecialcharsbx($item["TITLE"]) . '</a>';
    } else {
        $strReturn .= '<span aria-current="page">' . htmlspecialcharsbx($item["TITLE"]) . '</span>';
    }
    $strReturn .= '</li>';
}
$strReturn .= '</ol></nav>';
return $strReturn;
