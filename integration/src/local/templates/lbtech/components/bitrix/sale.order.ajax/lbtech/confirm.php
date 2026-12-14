<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

/**
 * @var array $arResult
 */
?>
<section class="page-hero container" aria-labelledby="page-title">
    <div class="page-title-row"><h1 id="page-title">Заявка отправлена</h1></div>
    <p>Менеджер проверит состав, стоимость и срок, затем пришлёт счёт или коммерческое предложение.</p>
</section>
<nav class="checkout-steps container internal-section" aria-label="Шаги заявки">
    <ol>
        <li><a class="checkout-steps-item" href="/cart/"><span class="checkout-steps-num">1</span>Корзина</a></li>
        <li><span class="checkout-steps-item"><span class="checkout-steps-num">2</span>Заявка</span></li>
        <li><span class="checkout-steps-item is-current" aria-current="step"><span class="checkout-steps-num">3</span>Готово</span></li>
    </ol>
</nav>

<?php if (!empty($arResult["ORDER"])): ?>
    <section class="checkout-section container internal-section checkout-confirmation" aria-labelledby="confirmation-title">
        <h2 id="confirmation-title">Заявка №<?=htmlspecialcharsbx($arResult["ORDER"]["ACCOUNT_NUMBER"])?> успешно создана</h2>
        <p>Оплата на сайте не требуется. Ответ менеджера будет направлен на указанные в заявке контакты.</p>
        <?php $order = Bitrix\Sale\Order::load((int)$arResult["ORDER"]["ID"]); ?>
        <?php if ($order): ?>
            <ul class="checkout-confirmation-items">
                <?php foreach ($order->getBasket() as $basketItem): ?>
                    <li>
                        <strong><?=htmlspecialcharsbx($basketItem->getField("NAME"))?> · <?=htmlspecialcharsbx($basketItem->getQuantity())?> шт.</strong>
                        <?php foreach ($basketItem->getPropertyCollection() as $property): ?>
                            <?php if ($property->getField("CODE") === "LBTEX_COMPONENTS"): ?>
                                <div class="checkout-kit-contents">
                                    <?php foreach (preg_split('/\r\n|\r|\n/', (string)$property->getField("VALUE")) as $componentName): ?>
                                        <span><?=htmlspecialcharsbx($componentName)?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($property->getField("CODE") === "LBTEX_CUSTOM_TEXT"): ?>
                                <div class="checkout-kit-contents"><span><?=htmlspecialcharsbx($property->getField("VALUE"))?></span></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <a class="button button-primary" href="/catalog/">Вернуться в каталог</a>
    </section>
<?php else: ?>
    <section class="checkout-section container internal-section checkout-confirmation">
        <h2>Не удалось открыть подтверждение</h2>
        <p><?=Loc::getMessage("SOA_ERROR_ORDER")?></p>
        <a class="button button-primary" href="/cart/">Вернуться в корзину</a>
    </section>
<?php endif; ?>
