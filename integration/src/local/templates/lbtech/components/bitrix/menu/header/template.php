<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>
<div class="nav-links">
<?php foreach ($arResult as $item): ?>
    <a href="<?= $item["LINK"] ?>"<?= $item["SELECTED"] ? ' aria-current="page"' : '' ?>><?= $item["TEXT"] ?></a>
<?php endforeach; ?>
</div>
