<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main;
use Bitrix\Main\Localization\Loc;

/** @var array $arParams */
/** @var array $arResult */
/** @var string $templateFolder */
/** @var string $templateName */
/** @var CBitrixBasketComponent $component */

$this->setFrameMode(true);
CJSCore::Init(["fx", "popup", "ajax"]);
Main\UI\Extension::load(["ui.mustache"]);
$this->addExternalJs($templateFolder . "/js/action-pool.js");
$this->addExternalJs($templateFolder . "/js/filter.js");
$this->addExternalJs($templateFolder . "/js/component.js");
$this->addExternalJs($templateFolder . "/cart.js?v=7");

$jsTemplates = new Main\IO\Directory(Main\Application::getDocumentRoot() . $templateFolder . "/js-templates");
foreach ($jsTemplates->getChildren() as $jsTemplate) {
    include $jsTemplate->getPath();
}

if ($arResult["EMPTY_BASKET"]) {
    include Main\Application::getDocumentRoot() . $templateFolder . "/empty.php";
    return;
}

if (!empty($arResult["ERROR_MESSAGE"])) {
    ShowError($arResult["ERROR_MESSAGE"]);
    return;
}
?>
<div id="basket-root" class="bx-basket bx-step-opacity" style="opacity: 0;">
  <div class="cart-page-grid container" data-server-cart>
    <div class="page-title-row cart-title-row">
      <h1 id="page-title">Корзина</h1>
      <button class="button button-secondary cart-share-button" type="button" id="share-cart"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/></svg><span>Поделиться ссылкой</span></button>
    </div>
    <section class="page-hero" aria-labelledby="page-title"><p>Позиции и количество для счёта или коммерческого предложения. Без регистрации.</p><p class="custom-size-feedback" id="share-feedback" aria-live="polite"></p></section>
    <div class="cart-aside-col"><div data-entity="basket-total-block"></div></div>
    <div class="cart-main-col">
      <section class="series-block" aria-labelledby="positions-title">
        <div class="section-heading">
          <div><h2 id="positions-title">Позиции</h2></div>
          <div class="series-heading-actions cart-heading-actions">
            <span class="cart-selection-actions" hidden><button class="button button-secondary" type="button" id="cart-delete"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M10 11v6"/><path d="M14 11v6"/></svg><span>Удалить выбранные</span></button><button class="button button-secondary" type="button" data-cart-download="xlsx"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 13h2"/><path d="M14 13h2"/><path d="M8 17h2"/><path d="M14 17h2"/></svg><span>Скачать Excel</span></button><button class="button button-secondary" type="button" data-cart-download="pdf"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg><span>Скачать PDF</span></button><button class="button button-secondary" type="button" id="cart-print"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/></svg><span>Печать</span></button></span>
            <button class="button button-secondary" type="button" id="add-list-open" data-add-list-open><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg><span>Добавить списком</span></button>
            <button class="button button-secondary" type="button" data-engineer-open><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 4 4"/></svg><span>Не нашли товар?</span></button>
          </div>
        </div>
        <p class="custom-size-feedback" id="download-feedback" aria-live="polite"></p>
        <div class="basket-items-list-wrapper" id="basket-items-list-wrapper">
          <div class="basket-items-list-container" id="basket-items-list-container">
            <div class="basket-items-list-overlay" id="basket-items-list-overlay" style="display: none;"></div>
            <div class="alert alert-warning" id="basket-warning" style="display: none;"><div data-entity="basket-general-warnings"></div><div data-entity="basket-item-warnings"></div></div>
            <div class="models-table-wrap cart-split" tabindex="0" role="region" aria-label="Позиции корзины">
              <div class="cart-body-panel">
                <table class="models-table cart-table cart-head-table"><colgroup><col class="col-check"><col class="col-photo"><col><col class="col-thor"><col class="col-params"><col class="col-qty"></colgroup><thead><tr><th><input class="cart-select" type="checkbox" id="cart-select-all" aria-label="Выбрать все позиции"></th><th>Фото</th><th>Серия и артикул</th><th>Thorlabs</th><th>Параметры</th><th>Количество</th></tr></thead></table>
                <div class="basket-items-list" id="basket-item-list"><div class="basket-search-not-found" id="basket-item-list-empty-result" style="display: none;">Позиции не найдены</div><table class="models-table cart-table cart-body-table basket-items-list-table" id="basket-item-table"><colgroup><col class="col-check"><col class="col-photo"><col><col class="col-thor"><col class="col-params"><col class="col-qty"></colgroup></table></div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
    <section class="internal-section cart-compatible" aria-labelledby="compatible-title"><div class="section-heading"><div><h2 id="compatible-title">Может понадобиться</h2></div></div><div class="series-grid"><article class="product-card"><a class="product-image" href="/catalog/scientific-systems/cage-30/"><img src="<?= SITE_TEMPLATE_PATH ?>/images/catalog-optomechanics.jpg" alt="Держатели Cage 30" width="960" height="540" loading="lazy"><span class="stock-status in-stock">В наличии</span></a><div class="product-info"><h3><a href="/catalog/scientific-systems/cage-30/">Держатели Cage 30</a></h3><div class="product-bottom"><span class="product-price">Цена по запросу</span><a href="/catalog/scientific-systems/cage-30/">Подробнее <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div></div></article><article class="product-card"><a class="product-image" href="/catalog/scientific-systems/cage-30/"><img src="<?= SITE_TEMPLATE_PATH ?>/images/series-rails.jpg" alt="Адаптеры и крепёж" width="1200" height="1200" loading="lazy"><span class="stock-status in-stock">В наличии</span></a><div class="product-info"><h3><a href="/catalog/scientific-systems/cage-30/">Адаптеры и крепёж</a></h3><div class="product-bottom"><span class="product-price">Цена по запросу</span><a href="/catalog/scientific-systems/cage-30/">Подробнее <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div></div></article></div></section>
  </div>
</div>
<?php
if (!empty($arResult["CURRENCIES"]) && Main\Loader::includeModule("currency")) {
    CJSCore::Init("currency");
    ?>
    <script>BX.Currency.setCurrencies(<?= CUtil::PhpToJSObject($arResult["CURRENCIES"], false, true, true) ?>);</script>
    <?php
}

$signer = new Main\Security\Sign\Signer();
$signedTemplate = $signer->sign($templateName, "sale.basket.basket");
$signedParams = $signer->sign(base64_encode(serialize($arParams)), "sale.basket.basket");
$messages = Loc::loadLanguageFile(__FILE__);
?>
<script>
  BX.message(<?= CUtil::PhpToJSObject($messages) ?>);
  BX.Sale.BasketComponent.init({
    result: <?= CUtil::PhpToJSObject($arResult, false, false, true) ?>,
    params: <?= CUtil::PhpToJSObject($arParams) ?>,
    template: '<?= CUtil::JSEscape($signedTemplate) ?>',
    signedParamsString: '<?= CUtil::JSEscape($signedParams) ?>',
    siteId: '<?= CUtil::JSEscape($component->getSiteId()) ?>',
    siteTemplateId: '<?= CUtil::JSEscape($component->getSiteTemplateId()) ?>',
    templateFolder: '<?= CUtil::JSEscape($templateFolder) ?>'
  });
</script>
