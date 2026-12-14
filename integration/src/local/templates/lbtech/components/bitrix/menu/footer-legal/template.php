<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>
<div>
<?php foreach ($arResult as $item): ?>
    <a href="<?= $item["LINK"] ?>"><?= $item["TEXT"] ?></a>
<?php endforeach; ?>
</div>
