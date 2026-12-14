<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["SECTIONS"])) {
    return;
}
?>
<div class="solutions-grid">
<?php foreach ($arResult["SECTIONS"] as $section):
    $this->AddEditAction($section["ID"], $section["EDIT_LINK"] ?? "", CIBlock::GetArrayByID($arResult["ID"], "SECTION_EDIT"));
    $this->AddDeleteAction($section["ID"], $section["DELETE_LINK"] ?? "", CIBlock::GetArrayByID($arResult["ID"], "SECTION_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
    $picture = $section["SOLUTION_PICTURE"];
?>
    <a class="solution-card" id="<?= $this->GetEditAreaId($section["ID"]) ?>" href="<?= htmlspecialcharsbx(CComponentEngine::MakePathFromTemplate($arParams["DETAIL_URL"] ?: "/solutions/#CODE#/", ["CODE" => $section["CODE"]])) ?>">
        <span class="solution-top"><span class="solution-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></span>
        <span class="solution-visual"><?php if ($picture): ?><img class="solution-glass" src="<?= htmlspecialcharsbx($picture["src"]) ?>" alt="<?= htmlspecialcharsbx($section["NAME"]) ?>" width="<?= (int) $picture["width"] ?>" height="<?= (int) $picture["height"] ?>" loading="lazy"><?php endif; ?></span>
        <strong><?= htmlspecialcharsbx($section["NAME"]) ?></strong>
    </a>
<?php endforeach; ?>
</div>
