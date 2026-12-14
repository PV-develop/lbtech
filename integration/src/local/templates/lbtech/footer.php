<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
</main>

<footer class="site-footer container" id="contacts">
    <div class="footer-main">
      <div class="footer-brand">
        <a class="footer-brands" href="/" aria-label="LLS и ЛБТЭК — на главную"><img src="<?= SITE_TEMPLATE_PATH ?>/images/lls-logo.svg" alt="LLS" width="108" height="36"><span class="footer-brand-divider" aria-hidden="true"></span><img src="<?= SITE_TEMPLATE_PATH ?>/images/lbtech-red.svg" alt="ЛБТЭК" width="92" height="22"></a>
        <?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/footer-tagline.php", "EDIT_TEMPLATE" => ""], false); ?>
        <span>ИНН · ОГРН · документы</span>
      </div>
      <?php $APPLICATION->IncludeComponent("bitrix:menu", "footer", ["ROOT_MENU_TYPE" => "footer_catalog", "MAX_LEVEL" => 1, "CACHE_TYPE" => "A", "MENU_CACHE_TYPE" => "A", "MENU_CACHE_TIME" => 3600, "MENU_CACHE_USE_GROUPS" => "N", "USE_EXT" => "N", "DELAY" => "N", "ALLOW_MULTI_SELECT" => "N", "TITLE" => "Каталог"]); ?>
      <?php $APPLICATION->IncludeComponent("bitrix:menu", "footer", ["ROOT_MENU_TYPE" => "footer_buyers", "MAX_LEVEL" => 1, "CACHE_TYPE" => "A", "MENU_CACHE_TYPE" => "A", "MENU_CACHE_TIME" => 3600, "MENU_CACHE_USE_GROUPS" => "N", "USE_EXT" => "N", "DELAY" => "N", "ALLOW_MULTI_SELECT" => "N", "TITLE" => "Покупателям"]); ?>
      <div class="footer-column footer-contacts"><strong>Контакты</strong><a href="tel:+74951366368"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/phone.php", "EDIT_TEMPLATE" => ""], false); ?></a><a href="mailto:info@lbtek.shop"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/email.php", "EDIT_TEMPLATE" => ""], false); ?></a></div>
    </div>
    <div class="footer-bottom"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/copyright.php", "EDIT_TEMPLATE" => ""], false); ?><?php $APPLICATION->IncludeComponent("bitrix:menu", "footer-legal", ["ROOT_MENU_TYPE" => "footer_legal", "MAX_LEVEL" => 1, "CACHE_TYPE" => "A", "MENU_CACHE_TYPE" => "A", "MENU_CACHE_TIME" => 3600, "MENU_CACHE_USE_GROUPS" => "N", "USE_EXT" => "N", "DELAY" => "N", "ALLOW_MULTI_SELECT" => "N", "TITLE" => ""]); ?><span>Главная страница</span></div>
  </footer>
</body>
</html>
