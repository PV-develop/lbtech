<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ITEMS"])) {
    return;
}
?>
<div class="knowledge-grid knowledge-grid-work">
<?php foreach ($arResult["ITEMS"] as $item):
    $this->AddEditAction($item["ID"], $item["EDIT_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($item["ID"], $item["DELETE_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
    $image = $item["WORK_IMAGE"];
?>
    <article class="article-card work-card" id="<?= $this->GetEditAreaId($item["ID"]) ?>"><div class="article-cover"><?php if ($image): ?><img src="<?= htmlspecialcharsbx($image["src"]) ?>" alt="<?= htmlspecialcharsbx($item["NAME"]) ?>" width="<?= (int) $image["width"] ?>" height="<?= (int) $image["height"] ?>" loading="lazy"><?php endif; ?></div><div class="article-content"><h3><?= htmlspecialcharsbx($item["NAME"]) ?></h3><p><?= htmlspecialcharsbx($item["PROPERTIES"]["TEXT"]["VALUE"] ?? "") ?></p><span class="work-card-term"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><?= htmlspecialcharsbx($item["PROPERTIES"]["TERM"]["VALUE"] ?? "") ?></span></div></article>
<?php endforeach; ?>
</div>
