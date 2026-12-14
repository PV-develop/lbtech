<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$currentSectionId = lbtechCurrentSectionId($arResult);
$currentSection = $currentSectionId > 0 ? Bitrix\Iblock\SectionTable::getList([
    "select" => ["ID", "NAME", "DESCRIPTION", "DEPTH_LEVEL"],
    "filter" => ["ID" => $currentSectionId, "ACTIVE" => "Y"],
])->fetch() : null;
$depth = (int) ($currentSection["DEPTH_LEVEL"] ?? 1);
if ($currentSection) {
    $APPLICATION->SetTitle($currentSection["NAME"]);
    if ($currentSection["DESCRIPTION"] !== "") {
        $APPLICATION->SetPageProperty("description", $currentSection["DESCRIPTION"]);
    }
    lbtechAddCatalogSectionChain($currentSectionId);
}
$bodyClass = $depth >= 3 ? "page-subcategory" : ($depth === 2 ? "page-category" : "page-catalog");
$APPLICATION->SetPageProperty("body_class", "page-inner " . $bodyClass);
$templateFile = $depth >= 3 ? "section-subcategory.php" : ($depth === 2 ? "section-category.php" : "section-direction.php");
require $_SERVER["DOCUMENT_ROOT"] . "/" . $this->GetFolder() . "/" . $templateFile;
?>
