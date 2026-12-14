<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
<script id="basket-total-template" type="text/html">
  <aside class="cart-summary" aria-labelledby="summary-title" data-entity="basket-checkout-aligner" data-total-quantity="{{TOTAL_QUANTITY}}">
    <h2 id="summary-title">Итог заявки</h2>
    <dl class="summary-list"><div><dt>Позиций</dt><dd id="summary-positions">{{POSITIONS}}</dd></div><div><dt>Штук</dt><dd id="summary-quantity">{{QUANTITY}}</dd></div><div><dt>Комплектов</dt><dd id="summary-kits">{{KITS}}</dd></div></dl>
    <p class="summary-note">Цену и срок пришлёт менеджер в счёте или КП. Онлайн-оплаты нет.</p>
    <button class="button button-primary" type="button" data-entity="basket-checkout-button" {{#DISABLE_CHECKOUT}}disabled{{/DISABLE_CHECKOUT}}>Оформить заявку</button>
    <button class="button button-secondary" type="button" id="get-kp">Получить КП в PDF</button>
    <p class="custom-size-feedback" id="summary-feedback" aria-live="polite"></p>
  </aside>
</script>
