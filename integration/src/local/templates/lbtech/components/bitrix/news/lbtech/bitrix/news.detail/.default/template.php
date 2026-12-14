<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$format = $arResult["PROPERTIES"]["FORMAT"]["VALUE_ENUM"] ?? $arResult["PROPERTIES"]["FORMAT"]["VALUE"] ?? "";
$readTime = $arResult["PROPERTIES"]["READ_TIME"]["VALUE"] ?? "";
$leadFirst = $arResult["PROPERTIES"]["LEAD_FIRST"]["VALUE"] ?? "";
$leadSecond = $arResult["PROPERTIES"]["LEAD_SECOND"]["VALUE"] ?? "";
$meta = array_filter([$arResult["DISPLAY_ACTIVE_FROM"] ?? "", $readTime]);
?>
<header class="article-page-header container">
  <h1><?= htmlspecialcharsbx($arResult["NAME"]) ?></h1>
  <div class="article-header-meta"><div class="article-author"><span><strong>Инженер ЛБТЭК</strong><small>Оптические системы</small></span></div><?php if ($meta): ?><span><?= htmlspecialcharsbx(implode(" · ", $meta)) ?></span><?php endif; ?></div>
</header>

<div class="article-lead container"><div class="article-lead-side"><h2 class="article-lead-title">Коротко</h2><p class="article-lead-note"><?= htmlspecialcharsbx($arResult["PREVIEW_TEXT"]) ?></p><svg class="article-lead-art" viewBox="0 0 240 220" aria-hidden="true"><g fill="none" stroke="#5B6470" stroke-width="1.5"><path d="M0 40h119M0 110h142M0 180h119"/><path d="M119 40l84 70M142 110h61M119 180l84-70"/></g><path d="M110 10q32 100 0 200-32-100 0-200Z" fill="none" stroke="#00A651" stroke-width="2"/><circle cx="205" cy="110" r="5" fill="#00A651"/></svg></div><div class="article-lead-steps">
  <?php if ($leadFirst): ?><div class="article-lead-step"><strong>Сначала</strong><p><?= htmlspecialcharsbx($leadFirst) ?></p></div><?php endif; ?>
  <?php if ($leadSecond): ?><div class="article-lead-step"><strong>Затем</strong><p><?= htmlspecialcharsbx($leadSecond) ?></p></div><?php endif; ?>
</div></div>

<?php
$toc = [];
preg_match_all('/<section\s+id="([^"]+)"><h2>(.*?)<\/h2>/', $arResult["DETAIL_TEXT"], $matches, PREG_SET_ORDER);
foreach ($matches as $match) {
    $toc[] = ["ID" => $match[1], "TITLE" => $match[2]];
}
?>
<div class="article-layout container internal-section">
  <?php if ($toc): ?>
  <nav class="article-toc" aria-label="Содержание"><div class="article-toc-head"><strong>Содержание</strong><?php if ($readTime): ?><span class="article-toc-time"><?= htmlspecialcharsbx($readTime) ?> чтения</span><?php endif; ?></div><ol><?php foreach ($toc as $item): ?><li><a href="#<?= htmlspecialcharsbx($item["ID"]) ?>"><?= $item["TITLE"] ?></a></li><?php endforeach; ?></ol></nav>
  <?php endif; ?>
  <article class="article-body">
    <?php if (trim((string) $arResult["DETAIL_TEXT"]) !== ""): ?>
    <?= $arResult["DETAIL_TEXT"] ?>
    <?php else: ?>
    <p><?= htmlspecialcharsbx($arResult["PREVIEW_TEXT"]) ?></p>
    <?php endif; ?>
  </article>
</div>
