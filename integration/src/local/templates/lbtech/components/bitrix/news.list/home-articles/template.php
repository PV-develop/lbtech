<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ITEMS"])) {
    return;
}
?>
<div class="knowledge-grid">
<?php foreach ($arResult["ITEMS"] as $item):
    $this->AddEditAction($item["ID"], $item["EDIT_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($item["ID"], $item["DELETE_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
    $format = $item["PROPERTIES"]["FORMAT"]["VALUE_ENUM"] ?? $item["PROPERTIES"]["FORMAT"]["VALUE"] ?? "";
    $readTime = $item["PROPERTIES"]["READ_TIME"]["VALUE"] ?? "";
    $meta = implode(" · ", array_filter([$format, $readTime]));
    $picture = $item["PREVIEW_PICTURE"] ?? [];
?>
    <article class="article-card" id="<?= $this->GetEditAreaId($item["ID"]) ?>">
        <div class="article-cover">
            <?php if ($meta !== ""): ?><span><?= $meta ?></span><?php endif; ?>
            <?php if (!empty($picture["SRC"])): ?>
            <img src="<?= $picture["SRC"] ?>" alt="<?= htmlspecialcharsbx($picture["ALT"] ?: $item["~NAME"]) ?>" width="<?= (int) ($picture["WIDTH"] ?: 900) ?>" height="<?= (int) ($picture["HEIGHT"] ?: 600) ?>" loading="lazy">
            <?php endif; ?>
        </div>
        <div class="article-content">
            <h3><?= $item["NAME"] ?></h3>
            <p><?= $item["PREVIEW_TEXT"] ?></p>
            <a href="<?= $item["DETAIL_PAGE_URL"] ?>">Читать материал <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a>
        </div>
    </article>
<?php endforeach; ?>
</div>
