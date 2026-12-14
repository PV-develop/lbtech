<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
<?php if ($arResult["LBTEX_ITEMS"] || $arResult["LBTEX_SECTIONS"]): ?>
  <?php if ($arResult["LBTEX_ITEMS"]): ?>
  <div class="search-result-items" role="listbox" aria-label="Позиции каталога">
    <?php foreach ($arResult["LBTEX_ITEMS"] as $item): ?>
    <button type="button" role="option" data-url="<?= htmlspecialcharsbx($item["URL"]) ?>"><?= $item["NAME"] ?></button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php if ($arResult["LBTEX_SECTIONS"]): ?>
  <div class="search-result-categories">
    <h3 class="search-result-caption">Разделы каталога</h3>
    <?php foreach ($arResult["LBTEX_SECTIONS"] as $section): ?>
    <a href="<?= htmlspecialcharsbx($section["URL"]) ?>"><?php if ($section["IMAGE"]): ?><img src="<?= htmlspecialcharsbx($section["IMAGE"]) ?>" alt="" width="64" height="64"><?php endif; ?><strong><?= htmlspecialcharsbx($section["NAME"]) ?></strong><span aria-hidden="true">›</span></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
<?php else: ?>
  <div class="search-result-items"><p>Совпадений не найдено.</p></div>
<?php endif; ?>
