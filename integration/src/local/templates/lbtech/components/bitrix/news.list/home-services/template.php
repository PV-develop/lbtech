<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ITEMS"])) {
    return;
}
?>
<div class="solutions-grid solutions-grid-three">
<?php foreach ($arResult["ITEMS"] as $item):
    $this->AddEditAction($item["ID"], $item["EDIT_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($item["ID"], $item["DELETE_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
    $image = $item["SERVICE_IMAGE"];
?>
    <a class="solution-card" id="<?= $this->GetEditAreaId($item["ID"]) ?>" href="<?= htmlspecialcharsbx($item["DETAIL_PAGE_URL"]) ?>"><span class="solution-top"><span class="solution-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></span><span class="solution-visual"><?php if ($image): ?><img src="<?= htmlspecialcharsbx($image["src"]) ?>" alt="<?= htmlspecialcharsbx($item["NAME"]) ?>" width="<?= (int) $image["width"] ?>" height="<?= (int) $image["height"] ?>" loading="lazy"><?php endif; ?></span><strong><?= htmlspecialcharsbx($item["NAME"]) ?></strong><p><?= htmlspecialcharsbx($item["PREVIEW_TEXT"]) ?></p></a>
<?php endforeach; ?>
</div>
