<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["SECTIONS"])) {
    return;
}
?>
<nav class="catalog-panel-grid" aria-label="Направления каталога">
<?php foreach ($arResult["SECTIONS"] as $section):
    $this->AddEditAction($section["ID"], $section["EDIT_LINK"] ?? "", CIBlock::GetArrayByID($arResult["ID"], "SECTION_EDIT"));
    $this->AddDeleteAction($section["ID"], $section["DELETE_LINK"] ?? "", CIBlock::GetArrayByID($arResult["ID"], "SECTION_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
    $icon = preg_replace("/[^a-z-]/", "", $section["UF_ICON"] ?? "") ?: "all";
?>
    <a id="<?= $this->GetEditAreaId($section["ID"]) ?>" href="<?= $section["SECTION_PAGE_URL"] ?>">
        <svg class="catalog-panel-icon" viewBox="0 0 24 24" aria-hidden="true"><use href="<?= SITE_TEMPLATE_PATH ?>/images/catalog-icons.svg#<?= $icon ?>"/></svg>
        <span><?= $section["NAME"] ?></span><small><?= $section["REAL_COUNT"] ?></small>
    </a>
<?php endforeach; ?>
</nav>
