<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

lbtechPrepareCatalogSections($arResult);
if (defined("BX_COMP_MANAGED_CACHE")) {
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $arResult["ID"]);
}
