<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ITEMS"])) {
    return;
}
$item = $arResult["ITEMS"][0];
$format = $item["PROPERTIES"]["FORMAT"]["VALUE_ENUM"] ?? $item["PROPERTIES"]["FORMAT"]["VALUE"] ?? "";
$readTime = $item["PROPERTIES"]["READ_TIME"]["VALUE"] ?? "";
$meta = implode(" · ", array_filter([$format, $readTime]));
$picture = $item["PREVIEW_PICTURE"] ?? [];
?>
<article class="article-card featured-article">
    <div class="article-cover">
        <?php if ($meta !== ""): ?><span><?= htmlspecialcharsbx($meta) ?></span><?php endif; ?>
        <?php if (!empty($picture["SRC"])): ?><img src="<?= htmlspecialcharsbx($picture["SRC"]) ?>" alt="<?= htmlspecialcharsbx($picture["ALT"] ?: $item["~NAME"]) ?>" width="<?= (int) ($picture["WIDTH"] ?: 900) ?>" height="<?= (int) ($picture["HEIGHT"] ?: 600) ?>"><?php endif; ?>
    </div>
    <div class="article-content"><h3><?= htmlspecialcharsbx($item["NAME"]) ?></h3><p><?= htmlspecialcharsbx($item["PREVIEW_TEXT"]) ?></p><a href="<?= htmlspecialcharsbx($item["DETAIL_PAGE_URL"]) ?>">Читать материал <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div>
</article>
