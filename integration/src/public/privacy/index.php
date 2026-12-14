<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-privacy");
$APPLICATION->SetTitle("Политика конфиденциальности");
$APPLICATION->AddChainItem("Политика конфиденциальности", "/privacy/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><span class="kit-label">Редакция от 24.11.2026</span><div class="page-title-row"><h1 id="page-title">Политика конфиденциальности</h1></div><p>Обработка персональных данных в формах и заявках. Финальный текст предоставляет юрист заказчика.</p></section>
    <div class="article-layout container internal-section"><nav class="article-toc" aria-label="Содержание"><strong>Содержание</strong><ol><li><a href="#privacy-general">Общие положения</a></li><li><a href="#privacy-data">Состав данных</a></li><li><a href="#privacy-purpose">Цели обработки</a></li><li><a href="#privacy-storage">Хранение и защита</a></li><li><a href="#privacy-rights">Права пользователя</a></li></ol></nav><article class="article-body legal-document"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/legal-privacy.php", "EDIT_TEMPLATE" => ""], false); ?></article></div>
    <section class="custom-size-card container internal-section custom-size-card-actions" aria-labelledby="download-title"><h2 id="download-title">Скачать PDF</h2><p>PDF будет сформирован из утверждённой редакции документа.</p><div class="kit-actions"><a class="button button-primary" href="/consultation/">Запросить политику PDF</a></div><p class="custom-size-feedback" id="download-feedback" aria-live="polite"></p></section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
