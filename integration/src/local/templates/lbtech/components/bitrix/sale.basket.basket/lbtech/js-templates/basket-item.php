<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
?>
<script id="basket-item-template" type="text/html">
  <tr class="basket-items-list-item-container{{#SHOW_RESTORE}} basket-items-list-item-container-expend{{/SHOW_RESTORE}}{{#IS_KIT}} cart-kit-row{{/IS_KIT}}{{#IS_CUSTOM}} cart-custom-row{{/IS_CUSTOM}}" id="basket-item-{{ID}}" data-entity="basket-item" data-id="{{ID}}"{{#IS_KIT}} data-cart-kit{{/IS_KIT}}>
    {{#SHOW_RESTORE}}
      <td class="basket-items-list-item-notification" colspan="6">
        <div class="basket-items-list-item-notification-inner basket-items-list-item-notification-removed" id="basket-item-height-aligner-{{ID}}">
          {{#SHOW_LOADING}}<div class="basket-items-list-item-overlay"></div>{{/SHOW_LOADING}}
          <div class="basket-items-list-item-removed-container">
            <div><?= Loc::getMessage("SBB_BASKET_ITEM_DELETED_MSGVER_1", ["#NAME#" => "<strong>{{NAME}}</strong>"]) ?></div>
            <div class="basket-items-list-item-removed-block"><button class="button button-secondary" type="button" data-entity="basket-item-restore-button"><?= Loc::getMessage("SBB_BASKET_ITEM_RESTORE") ?></button><button class="cart-restore-close" type="button" data-entity="basket-item-close-restore-button" aria-label="Скрыть уведомление">×</button></div>
          </div>
        </div>
      </td>
    {{/SHOW_RESTORE}}
    {{^SHOW_RESTORE}}
      <td><input class="cart-select" type="checkbox" aria-label="Выбрать {{NAME}}"></td>
      <td>
        {{#IS_KIT}}<span class="cart-kit-photos"><img src="<?= SITE_TEMPLATE_PATH ?>/images/catalog-optomechanics.jpg" alt="" width="64" height="64"><img src="<?= SITE_TEMPLATE_PATH ?>/images/catalog-optical-components.jpg" alt="" width="64" height="64"><img src="<?= SITE_TEMPLATE_PATH ?>/images/catalog-optomechanics.jpg" alt="" width="64" height="64"></span>{{/IS_KIT}}
        {{^IS_KIT}}{{#DETAIL_PAGE_URL}}<a href="{{DETAIL_PAGE_URL}}" class="basket-item-image-link">{{/DETAIL_PAGE_URL}}<img class="cart-item-image" alt="{{NAME}}" width="64" height="64" src="{{{IMAGE_URL}}}{{^IMAGE_URL}}<?= $templateFolder ?>/images/no_photo.png{{/IMAGE_URL}}">{{#DETAIL_PAGE_URL}}</a>{{/DETAIL_PAGE_URL}}{{/IS_KIT}}
      </td>
      <td>
        <div class="cart-item-description">
          {{#IS_KIT}}
            {{#DETAIL_PAGE_URL}}<a href="{{DETAIL_PAGE_URL}}" class="cart-item-link">{{/DETAIL_PAGE_URL}}<span class="cart-kit-name"><strong>{{NAME}}</strong><span class="cart-kit-composition">{{KIT_SUMMARY}}</span></span>{{#DETAIL_PAGE_URL}}</a>{{/DETAIL_PAGE_URL}}
          {{/IS_KIT}}
          {{^IS_KIT}}
            {{#DETAIL_PAGE_URL}}<a href="{{DETAIL_PAGE_URL}}" class="cart-item-link">{{/DETAIL_PAGE_URL}}{{#SERIES_NAME}}<strong>{{SERIES_NAME}}</strong><br>{{/SERIES_NAME}}<span data-entity="basket-item-name">{{NAME}}</span>{{#DETAIL_PAGE_URL}}</a>{{/DETAIL_PAGE_URL}}
          {{/IS_KIT}}
          <button type="button" hidden data-entity="basket-item-delete">Удалить {{NAME}}</button>
          {{#NOT_AVAILABLE}}<p class="cart-item-warning"><?= Loc::getMessage("SBB_BASKET_ITEM_NOT_AVAILABLE") ?>.</p>{{/NOT_AVAILABLE}}
          {{#DELAYED}}<p class="cart-item-warning"><?= Loc::getMessage("SBB_BASKET_ITEM_DELAYED") ?>. <button type="button" data-entity="basket-item-remove-delayed"><?= Loc::getMessage("SBB_BASKET_ITEM_REMOVE_DELAYED") ?></button></p>{{/DELAYED}}
          {{#WARNINGS.length}}<div class="cart-item-warning" data-entity="basket-item-warning-node">{{#WARNINGS}}<div data-entity="basket-item-warning-text">{{{.}}}</div>{{/WARNINGS}}<button type="button" data-entity="basket-item-warning-close">×</button></div>{{/WARNINGS.length}}
        </div>
      </td>
      <td>{{THORLABS}}</td>
      {{#IS_CUSTOM}}<td colspan="2" class="cart-custom-params">{{PARAMETERS}}</td>{{/IS_CUSTOM}}
      {{^IS_CUSTOM}}
        <td>{{#IS_KIT}}<button class="cart-kit-toggle" type="button" data-kit-toggle aria-expanded="false" aria-label="Показать состав комплекта">Комплект<svg class="cart-kit-chevron" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button>{{/IS_KIT}}{{^IS_KIT}}{{PARAMETERS}}{{/IS_KIT}}</td>
        <td>
          <span class="qty-stepper{{#NOT_AVAILABLE}} disabled{{/NOT_AVAILABLE}}" data-entity="basket-item-quantity-block">
            <button class="qty-step" type="button" data-entity="basket-item-quantity-minus" aria-label="Уменьшить количество">−</button>
            <input type="text" inputmode="numeric" class="model-quantity" value="{{QUANTITY}}" {{#NOT_AVAILABLE}}disabled{{/NOT_AVAILABLE}} data-value="{{QUANTITY}}" data-entity="basket-item-quantity-field" id="basket-item-quantity-{{ID}}" aria-label="Количество {{NAME}}">
            <button class="qty-step" type="button" data-entity="basket-item-quantity-plus" aria-label="Увеличить количество">+</button>
          </span>
          {{#SHOW_LOADING}}<div class="basket-items-list-item-overlay"></div>{{/SHOW_LOADING}}
        </td>
      {{/IS_CUSTOM}}
    {{/SHOW_RESTORE}}
  </tr>
  {{#IS_KIT}}{{#KIT_COMPONENTS}}
    <tr class="cart-kit-item" data-kit-parent="{{ID}}" data-kit-component="{{INDEX}}" hidden><td class="cart-kit-indent" aria-hidden="true"></td><td><img class="cart-item-image" src="{{IMAGE}}" alt="" width="64" height="64"></td><td colspan="2"><strong>{{NAME}}</strong><br>{{ARTICLE}}</td><td>{{PARAMS}}</td><td>{{QUANTITY}}</td></tr>
  {{/KIT_COMPONENTS}}{{/IS_KIT}}
</script>
