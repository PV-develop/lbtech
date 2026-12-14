<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";

$APPLICATION->SetTitle("Оформление заявки — ЛБТЭК");
$APPLICATION->SetPageProperty("description", "Оформление заявки без регистрации и онлайн-оплаты");
$APPLICATION->SetPageProperty("body_class", "page-inner page-checkout page-checkout-server");
$APPLICATION->SetPageProperty("robots", "noindex, nofollow");
$APPLICATION->AddChainItem("Корзина", "/cart/");
$APPLICATION->AddChainItem("Оформление заявки", "/checkout/");
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);

$APPLICATION->IncludeComponent("bitrix:sale.order.ajax", "lbtech", [
    "PATH_TO_BASKET" => "/cart/",
    "PATH_TO_PERSONAL" => "/",
    "PATH_TO_PAYMENT" => "/checkout/",
    "PATH_TO_AUTH" => "/",
    "PAY_FROM_ACCOUNT" => "N",
    "ONLY_FULL_PAY_FROM_ACCOUNT" => "N",
    "ALLOW_AUTO_REGISTER" => "Y",
    "SEND_NEW_USER_NOTIFY" => "N",
    "ALLOW_APPEND_ORDER" => "Y",
    "DELIVERY_NO_AJAX" => "N",
    "DELIVERY_NO_SESSION" => "Y",
    "SHOW_VAT_PRICE" => "N",
    "SHOW_PICKUP_MAP" => "N",
    "SHOW_MAP_IN_PROPS" => "N",
    "SHOW_COUPONS" => "N",
    "USE_PREPAYMENT" => "N",
    "USER_CONSENT" => "N",
    "PRODUCT_COLUMNS_VISIBLE" => ["PREVIEW_PICTURE", "PROPS"],
    "USE_PRELOAD" => "N",
    "SHOW_ORDER_BUTTON" => "always",
    "SHOW_TOTAL_ORDER_BUTTON" => "Y",
    "HIDE_ORDER_DESCRIPTION" => "Y",
    "USE_CUSTOM_MAIN_MESSAGES" => "Y",
    "MESS_ORDER" => "Отправить заявку",
    "COMPATIBLE_MODE" => "Y",
    "BASKET_IMAGES_SCALING" => "adaptive",
    "EMPTY_BASKET_HINT_PATH" => "/catalog/",
    "ACTION_VARIABLE" => "soa-action",
    "SET_TITLE" => "N",
]);

require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
