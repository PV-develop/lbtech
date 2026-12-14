<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";

$APPLICATION->SetTitle("Корзина — заявка ЛБТЭК");
$APPLICATION->SetPageProperty("description", "Корзина с позициями и количеством для заявки менеджеру, без цен и регистрации");
$APPLICATION->SetPageProperty("body_class", "page-inner page-cart page-cart-server");
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("robots", "noindex, nofollow");
$APPLICATION->AddChainItem("Корзина", "/cart/");

$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
$APPLICATION->IncludeComponent("bitrix:sale.basket.basket", "lbtech", [
    "PATH_TO_BASKET" => "/cart/",
    "PATH_TO_ORDER" => "/checkout/",
    "COLUMNS_LIST_EXT" => ["PREVIEW_PICTURE", "PROPS", "DELETE"],
    "COLUMNS_LIST_MOBILE" => ["PREVIEW_PICTURE", "PROPS", "DELETE"],
    "HIDE_COUPON" => "Y",
    "PRICE_VAT_SHOW_VALUE" => "N",
    "PRICE_DISPLAY_MODE" => "N",
    "QUANTITY_FLOAT" => "N",
    "CORRECT_RATIO" => "N",
    "AUTO_CALCULATION" => "Y",
    "USE_PREPAYMENT" => "N",
    "USE_GIFTS" => "N",
    "SHOW_FILTER" => "N",
    "SHOW_RESTORE" => "N",
    "USE_DYNAMIC_SCROLL" => "N",
    "EMPTY_BASKET_HINT_PATH" => "/catalog/",
    "ACTION_VARIABLE" => "basketAction",
    "COMPATIBLE_MODE" => "Y",
    "BASKET_IMAGES_SCALING" => "adaptive",
    "TOTAL_BLOCK_DISPLAY" => ["top"],
]);

?>
<div class="modal" id="add-list-modal" hidden>
  <div class="modal-backdrop" data-modal-close></div>
  <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="add-list-title">
    <button class="modal-close" type="button" data-modal-close aria-label="Закрыть окно"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    <h2 id="add-list-title">Добавить списком</h2>
    <p>Вставьте артикулы, включая Thorlabs, или загрузите файл спецификации.</p>
    <form class="request-form" id="add-list-form" action="/local/ajax/basket.php" method="post" enctype="multipart/form-data"><label class="form-textarea-label"><textarea name="articles" placeholder=" "></textarea><span>Список артикулов</span></label><label class="upload-zone" for="spec-file"><input id="spec-file" name="spec_file" type="file" accept=".xls,.xlsx,.pdf"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/></svg><span><strong>Файл спецификации</strong><span>.xls / .xlsx / .pdf</span></span></label><button class="button button-primary" type="submit">Добавить в корзину</button><p class="form-feedback" id="form-feedback" aria-live="polite"></p></form>
  </div>
</div>
<div class="modal" id="engineer-modal" hidden>
  <div class="modal-backdrop" data-modal-close></div>
  <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="engineer-modal-title">
    <button class="modal-close" type="button" data-modal-close aria-label="Закрыть окно"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    <h2 id="engineer-modal-title">Позиция для инженера</h2>
    <p>Нужен аналог или позиция, которой нет в каталоге? Добавьте свободный текст и передайте его в заявке.</p>
    <form class="request-form" id="engineer-form"><label class="form-textarea-label"><textarea name="engineer-item" required placeholder=" "></textarea><span>Что нужно найти</span></label><button class="button button-primary" type="submit" id="engineer-add">Добавить в заявку</button><p class="custom-size-feedback" id="engineer-feedback" aria-live="polite"></p></form>
  </div>
</div>
<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
