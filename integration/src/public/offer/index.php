<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

$APPLICATION->SetPageProperty("use_internal_assets", "Y");
$APPLICATION->SetPageProperty("body_class", "page-inner page-offer");
$APPLICATION->SetTitle("Публичная оферта");
$APPLICATION->AddChainItem("Публичная оферта", "/offer/");
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php";
?>
<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><span class="kit-label">Редакция от 24.11.2026</span><div class="page-title-row"><h1 id="page-title">Публичная оферта</h1></div><p>Документ определяет условия оформления заявки, счёта и поставки. Финальный текст предоставляет юрист заказчика.</p></section>
    <div class="article-layout container internal-section"><nav class="article-toc" aria-label="Содержание"><strong>Содержание</strong><ol><li><a href="#offer-general">Общие условия</a></li><li><a href="#offer-request">Заявка и счёт</a></li><li><a href="#offer-delivery">Поставка</a></li><li><a href="#offer-documents">Документы</a></li></ol></nav><article class="article-body legal-document"><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", ["AREA_FILE_SHOW" => "file", "PATH" => SITE_TEMPLATE_PATH . "/include/legal-offer.php", "EDIT_TEMPLATE" => ""], false); ?></article></div>
    <section class="custom-size-card container internal-section custom-size-card-actions" aria-labelledby="download-title"><h2 id="download-title">Скачать PDF</h2><p>PDF будет сформирован из утверждённой редакции документа.</p><div class="kit-actions"><a class="button button-primary" href="/consultation/">Запросить оферту PDF</a></div><p class="custom-size-feedback" id="download-feedback" aria-live="polite"></p></section>
<?php require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php";
