<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$count = (int) ($arResult["NUM_PRODUCTS"] ?? 0);
?>
<a class="cart-link" href="<?= htmlspecialcharsbx($arParams["PATH_TO_BASKET"]) ?>" aria-label="Корзина, <?= $count ?> <?= lbtechPlural($count, "товар", "товара", "товаров") ?>">
    <img class="cart-icon" src="<?= SITE_TEMPLATE_PATH ?>/images/shopping-cart.svg" alt="" width="24" height="24">
    <span class="cart-count"><?= $count ?></span>
</a>
