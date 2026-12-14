<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>
<div class="footer-column">
    <strong><?= htmlspecialcharsbx($arParams["TITLE"] ?? "") ?></strong>
<?php foreach ($arResult as $item): ?>
    <a href="<?= $item["LINK"] ?>"><?= $item["TEXT"] ?></a>
<?php endforeach; ?>
</div>
