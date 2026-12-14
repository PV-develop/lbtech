<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ITEMS"])) {
    return;
}
?>
<div class="case-list">
<?php foreach ($arResult["ITEMS"] as $item):
    $this->AddEditAction($item["ID"], $item["EDIT_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($item["ID"], $item["DELETE_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
    $image = $item["CASE_IMAGE"];
?>
    <article class="article-card case-card" id="<?= $this->GetEditAreaId($item["ID"]) ?>">
        <div class="article-cover"><span><?= htmlspecialcharsbx($item["PROPERTIES"]["META"]["VALUE"] ?? "") ?></span><?php if ($image): ?><img src="<?= htmlspecialcharsbx($image["src"]) ?>" alt="<?= htmlspecialcharsbx($item["NAME"]) ?>" width="<?= (int) $image["width"] ?>" height="<?= (int) $image["height"] ?>" loading="lazy"><?php endif; ?></div>
        <div class="article-content"><h3><?= htmlspecialcharsbx($item["NAME"]) ?></h3><dl class="case-facts"><div><dt>Задача</dt><dd><?= htmlspecialcharsbx($item["PROPERTIES"]["TASK"]["VALUE"] ?? "") ?></dd></div><div><dt>Что поставили</dt><dd><?= htmlspecialcharsbx($item["PROPERTIES"]["SOLUTION_TEXT"]["VALUE"] ?? "") ?></dd></div><div><dt>Результат</dt><dd><?= htmlspecialcharsbx($item["PROPERTIES"]["RESULT"]["VALUE"] ?? "") ?></dd></div></dl></div>
    </article>
<?php endforeach; ?>
</div>
