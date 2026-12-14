<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-about");
$APPLICATION->SetTitle("О компании");
$APPLICATION->AddChainItem("О компании", "/about/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
$APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]);
?>
<section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title">О компании</h1></div><p><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/about-description.php", "EDIT_TEMPLATE" => ""], false); ?></p></section>

<section class="stats-section stats-focus container internal-section" aria-labelledby="numbers-title"><div class="stats-heading"><h2 id="numbers-title">Компания в цифрах</h2></div><div class="stats-grid"><div class="stat-item"><strong><?= lbtechCatalogStats()["elements"] ?></strong><p>позиций в структуре каталога</p></div><div class="stat-item"><strong>200+</strong><p>университетов, институтов и организаций</p></div><div class="stat-item"><strong><?= (int) date("Y") - 2018 ?></strong><p>лет работы с 2018 года</p></div></div></section>

<section class="buyers-section container internal-section" aria-labelledby="partnership-title"><div class="buyers-main"><h2 id="partnership-title">Официальное партнёрство с LBTEK</h2></div><div class="buyers-action"><p>Каталожные данные, сроки, гарантия и документы согласуются с производителем. Для клиента — понятная поставка и инженерная поддержка.</p><a class="button button-dark" href="/catalog/">Перейти в каталог <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div></section>

<section class="internal-section container" aria-labelledby="sections-title"><div class="section-heading"><div><h2 id="sections-title">4 раздела компании</h2></div></div><div class="directions-grid directions-grid-four">
  <?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/about-sections.php", "EDIT_TEMPLATE" => ""], false); ?>
</div></section>

<section class="internal-section container" aria-labelledby="clients-title"><div class="section-heading"><div><h2 id="clients-title">Клиенты</h2></div><span class="page-count">Логотипы предоставляет заказчик</span></div><div class="logo-row"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/about-clients.php", "EDIT_TEMPLATE" => ""], false); ?></div></section>

<section class="buyers-section container" aria-labelledby="contact-title"><div class="buyers-main"><h2 id="contact-title">Обсудить задачу</h2></div><div class="buyers-action"><p>Перейдите в каталог или опишите инженеру требуемую установку и параметры.</p><a class="button button-dark" href="/consultation/">Консультация инженера <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div></section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"; ?>
