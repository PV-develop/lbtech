<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["SECTIONS"])) {
    return;
}
?>
<div class="catalog-secondary">
<?php foreach ($arResult["SECTIONS"] as $section):
    $this->AddEditAction($section["ID"], $section["EDIT_LINK"] ?? "", CIBlock::GetArrayByID($arResult["ID"], "SECTION_EDIT"));
    $this->AddDeleteAction($section["ID"], $section["DELETE_LINK"] ?? "", CIBlock::GetArrayByID($arResult["ID"], "SECTION_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
    $icon = preg_replace("/[^a-z-]/", "", $section["UF_ICON"] ?? "") ?: "all";
?>
    <a id="<?= $this->GetEditAreaId($section["ID"]) ?>" href="<?= htmlspecialcharsbx($section["SECTION_PAGE_URL"]) ?>">
        <svg class="catalog-icon" viewBox="0 0 24 24" aria-hidden="true"><use href="<?= SITE_TEMPLATE_PATH ?>/images/catalog-icons.svg#<?= $icon ?>"/></svg>
        <span class="secondary-copy"><strong><?= htmlspecialcharsbx($section["NAME"]) ?></strong><small><?= $section["REAL_COUNT"] ?> <?= lbtechPlural($section["REAL_COUNT"], "позиция", "позиции", "позиций") ?></small></span>
        <span class="secondary-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
    </a>
<?php endforeach; ?>
<?php if (($arParams["SHOW_ALL_LINK"] ?? "N") === "Y"): ?>
    <a class="catalog-all" href="<?= htmlspecialcharsbx($arParams["ALL_URL"] ?: "/catalog/") ?>">
        <svg class="catalog-icon" viewBox="0 0 24 24" aria-hidden="true"><use href="<?= SITE_TEMPLATE_PATH ?>/images/catalog-icons.svg#all"/></svg>
        <span class="secondary-copy"><strong><?= htmlspecialcharsbx($arParams["ALL_LABEL"] ?: "Все направления") ?></strong><small><?= lbtechCatalogStats()["sections"] ?> <?= lbtechPlural(lbtechCatalogStats()["sections"], "направление", "направления", "направлений") ?></small></span>
        <span class="secondary-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span>
    </a>
<?php endif; ?>
</div>
