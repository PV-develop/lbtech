<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ID"])) {
    return;
}
$this->AddEditAction($arResult["ID"], $arResult["EDIT_LINK"], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_EDIT"));
$this->AddDeleteAction($arResult["ID"], $arResult["DELETE_LINK"], CIBlock::GetArrayByID($arResult["IBLOCK_ID"], "ELEMENT_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
?>


    <section class="product-detail container" aria-labelledby="product-title">
      <div class="product-layout">
        <div class="product-gallery" aria-label="Изображения товара">
    <?php $firstImage = $arResult["GALLERY"][0]; ?>
    <div class="product-gallery-main"><img id="series-main-image" src="<?= $firstImage["SRC"] ?>" alt="<?= htmlspecialcharsbx($firstImage["ALT"]) ?>" width="<?= (int) $firstImage["WIDTH"] ?>" height="<?= (int) $firstImage["HEIGHT"] ?>"></div>
    <div class="product-thumbnails" aria-label="Выбрать изображение">
    <?php foreach ($arResult["GALLERY"] as $index => $image): ?>
        <button class="product-thumbnail" type="button" aria-pressed="<?= $index === 0 ? "true" : "false" ?>" data-full="<?= $image["SRC"] ?>" data-alt="<?= htmlspecialcharsbx($image["ALT"]) ?>"><img src="<?= $image["SRC"] ?>" alt="" width="<?= (int) $image["WIDTH"] ?>" height="<?= (int) $image["HEIGHT"] ?>" loading="lazy"></button>
    <?php endforeach; ?>
    </div>
</div>

        <div class="product-summary">
          <span class="product-brand"><?= $arResult["PROPERTIES"]["BRAND"]["VALUE"] ?? "LLS" ?><?= !empty($arResult["SECTION"]["NAME"]) ? " · " . $arResult["SECTION"]["NAME"] : "" ?></span>
          <h1 id="product-title"><?= $arResult["NAME"] ?></h1>
          <div class="product-meta"><span><?= $arResult["MODEL_COUNT"] ?> <?= lbtechPlural($arResult["MODEL_COUNT"], "модель и модификация", "модели и модификации", "моделей и модификаций") ?></span><span>Серия <?= $arResult["PROPERTIES"]["SERIES_CODE"]["VALUE"] ?? "" ?></span></div>
          <ul class="series-benefits">
    <?php foreach ($arResult["PROPERTIES"]["BENEFITS"]["VALUE"] ?? [] as $benefit): ?>
    <li><?= $benefit ?></li>
    <?php endforeach; ?>
</ul>
          <p class="series-price-note"><strong>Цена по запросу</strong>Выберите модели и количество — менеджер пришлёт стоимость и срок в счёте или КП.<span class="series-price-actions"><a class="button button-dark" href="#models">Выбрать модель</a><a class="button button-secondary" href="#kit">Выбрать комплект</a></span></p>
        </div>
      </div>
    </section>

    <section class="series-block container" data-tabs aria-label="Модели, характеристики, комплекты и документы серии">
      <div class="parameter-filters product-tabs" role="tablist" aria-label="Разделы карточки серии"><button class="parameter-filter" id="product-tab-models" type="button" role="tab" data-tab="models" aria-selected="true" aria-controls="models">Модели</button><button class="parameter-filter" id="product-tab-specs" type="button" role="tab" data-tab="specs" aria-selected="false" aria-controls="specs" tabindex="-1">Характеристики</button><button class="parameter-filter" id="product-tab-kit" type="button" role="tab" data-tab="kit" aria-selected="false" aria-controls="kit" tabindex="-1">Сборка и комплекты</button><button class="parameter-filter" id="product-tab-docs" type="button" role="tab" data-tab="docs" aria-selected="false" aria-controls="docs" tabindex="-1">Документы</button></div>

      <div class="product-tab-panel" id="models" role="tabpanel" aria-labelledby="product-tab-models" data-tab-panel="models">
      <h2>Модели серии</h2>
      <div class="models-table-wrap" tabindex="0" role="region" aria-label="Таблица моделей <?= htmlspecialcharsbx($arResult["NAME"]) ?>">
        <table class="models-table">
          <thead><tr><th>Артикул</th><?php if ($arResult["MODEL_VIEW"] === "lens"): ?><th>Ø</th><th>f</th><th>Материал</th><?php else: ?><th>Посадка</th><th>Стандарт</th><?php endif; ?><th>Аналог Thorlabs</th><th></th></tr></thead>
          <tbody>
    <?php foreach ($arResult["MODELS"] as $model): ?>
    <tr>
        <td data-label="Артикул"><span class="model-id"><button class="model-article" type="button" data-copy="<?= $model["ARTICLE"] ?>" title="Скопировать артикул"><?= $model["ARTICLE"] ?></button><span class="stock-chip<?= $model["STOCK_TEXT"] === "На складе" ? "" : " stock-chip-order" ?>"><?= $model["STOCK_TEXT"] ?></span></span></td>
        <?php if ($arResult["MODEL_VIEW"] === "lens"): ?>
        <td data-label="Ø"><?= $model["DIAMETER"] ?> мм</td>
        <td data-label="f"><?= $model["FOCAL"] ?> мм</td>
        <td data-label="Материал"><?= $model["MATERIAL"] ?></td>
        <?php else: ?>
        <td data-label="Посадка"><?= $model["SEAT"] ?></td>
        <td data-label="Стандарт"><?= $model["STANDARD"] ?></td>
        <?php endif; ?>
        <td data-label="Аналог Thorlabs"><?= $model["THORLABS"] ?></td>
        <td><span class="model-buy"><span class="qty-stepper" hidden><button class="qty-step" type="button" data-step="-1" aria-label="Уменьшить количество">−</button><input class="model-quantity" type="number" value="1" min="1" max="99" aria-label="Количество <?= $model["ARTICLE"] ?>"><button class="qty-step" type="button" data-step="1" aria-label="Увеличить количество">+</button></span><button class="button model-add" type="button" data-model-add="<?= $model["ARTICLE"] ?>" data-offer-id="<?= $model["ID"] ?>" aria-pressed="false">В корзину</button></span></td>
    </tr>
    <?php endforeach; ?>
</tbody>
        </table>
      </div>
      </div>

      <div class="product-tab-panel" id="specs" role="tabpanel" aria-labelledby="product-tab-specs" data-tab-panel="specs" hidden>
      <h2>Характеристики серии</h2>
      <?php if ($arResult["SPECS"]): ?>
      <table class="specs-table"><tbody>
        <?php foreach ($arResult["SPECS"] as $spec): ?>
        <tr><th scope="row"><?= htmlspecialcharsbx($spec["NAME"]) ?></th><td><?= htmlspecialcharsbx($spec["VALUE"]) ?></td></tr>
        <?php endforeach; ?>
      </tbody></table>
      <?php else: ?>
      <p>Характеристики для этой серии пока не заполнены.</p>
      <?php endif; ?>
      </div>

      <div class="product-tab-panel" id="kit" role="tabpanel" aria-labelledby="product-tab-kit" data-tab-panel="kit" hidden>
      <h2>Сборка и комплекты</h2>
      <?php if ($arResult["KIT"]): $kit = $arResult["KIT"]; ?>
      <div class="kit-card">
        <div class="kit-visual"><img src="<?= $kit["IMAGE"] ?: SITE_TEMPLATE_PATH . "/images/series-cage-60.jpg" ?>" alt="<?= htmlspecialcharsbx($kit["NAME"]) ?>" width="1200" height="673" loading="lazy"><p>Схема и состав комплекта настраиваются менеджером в админке.</p></div>
        <div class="kit-content">
          <span class="kit-label">Комплект</span>
          <h3><?= $kit["NAME"] ?></h3>
          <ul class="kit-list">
            <?php foreach ($kit["COMPONENTS"] as $kitComponent): ?>
            <li><label><input type="checkbox" checked data-kit-item="<?= htmlspecialcharsbx($kitComponent["NAME"]) ?>"><?= $kitComponent["NAME"] ?></label><span><?= $kitComponent["META"] ?></span><small><?= $kitComponent["QUANTITY"] ?></small></li>
            <?php endforeach; ?>
          </ul>
          <div class="kit-actions"><button class="button kit-add" type="button" data-kit-add data-offer-id="<?= $kit["ID"] ?>" aria-pressed="false">Комплект в корзину</button></div>
        </div>
      </div>
      <?php else: ?>
      <p>Для этой серии комплект пока не настроен.</p>
      <?php endif; ?>
      </div>

      <div class="product-tab-panel" id="docs" role="tabpanel" aria-labelledby="product-tab-docs" data-tab-panel="docs" hidden>
      <h2>Документация</h2>
      <?php if ($arResult["DOCUMENTS"]): ?>
      <ul class="document-list document-list-files">
        <?php foreach ($arResult["DOCUMENTS"] as $document): ?>
        <li><a class="doc-file doc-file-<?= $document["CLASS"] ?>" href="<?= htmlspecialcharsbx($document["URL"]) ?>" download><span class="doc-file-body"><span class="doc-file-name"><?= htmlspecialcharsbx($document["NAME"]) ?></span><span class="doc-file-meta"><?= $document["EXTENSION"] ?> · <?= $document["SIZE"] ?></span></span></a></li>
        <?php endforeach; ?>
      </ul>
      <?php else: ?>
      <p>Документация для этой серии пока не загружена.</p>
      <?php endif; ?>
      </div>

      <p class="copy-feedback" id="copy-feedback" aria-live="polite"></p>
      <p class="cart-feedback" id="cart-feedback" aria-live="polite"></p>
    </section>

    <section class="series-block container series-description" aria-labelledby="description-title">
    <div class="section-heading"><div><h2 id="description-title">Описание и применение</h2></div></div>
    <?= $arResult["DETAIL_TEXT"] ?>
</section>

    <section class="series-block container" aria-labelledby="compatible-title">
      <div class="section-heading"><div><h2 id="compatible-title">Совместимые компоненты</h2></div><div class="series-slider-controls" aria-label="Управление слайдером совместимых компонентов"><button class="hero-slider-button" type="button" data-series-direction="previous" aria-label="Предыдущие компоненты" aria-controls="series-grid" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg></button><button class="hero-slider-button" type="button" data-series-direction="next" aria-label="Следующие компоненты" aria-controls="series-grid"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></button></div></div>
      <?php
      $compatibleIds = $arResult["PROPERTIES"]["COMPATIBLE_SERIES"]["VALUE"] ?? [];
      $compatibleIds = array_values(array_filter(array_map("intval", is_array($compatibleIds) ? $compatibleIds : [$compatibleIds])));
      ?>
      <?php if ($compatibleIds): ?>
      <?php $GLOBALS["lbtechCompatibleSeriesFilter"] = ["ID" => $compatibleIds]; ?>
      <?php $APPLICATION->IncludeComponent("bitrix:catalog.section", "home-popular", [
          "IBLOCK_TYPE" => "lbtech",
          "IBLOCK_ID" => lbtechIblockId("catalog"),
          "SECTION_ID" => 0,
          "INCLUDE_SUBSECTIONS" => "Y",
          "FILTER_NAME" => "lbtechCompatibleSeriesFilter",
          "PROPERTY_CODE" => ["AVAILABILITY"],
          "PAGE_ELEMENT_COUNT" => 100,
          "SORT_BY1" => "SORT",
          "SORT_ORDER1" => "ASC",
          "CACHE_TYPE" => "A",
          "CACHE_TIME" => 3600,
          "CACHE_FILTER" => "Y",
          "CACHE_GROUPS" => "N",
          "DISPLAY_PANEL" => "Y",
          "DISPLAY_TOP_PAGER" => "N",
          "DISPLAY_BOTTOM_PAGER" => "N",
          "GRID_ID" => "series-grid",
          "ARIA_LABEL" => "Совместимые компоненты",
          "SLIDER" => "Y",
      ]); ?>
      <?php else: ?>
      <p>Совместимые компоненты для этой серии пока не связаны.</p>
      <?php endif; ?>
    </section>

    <section class="buyers-section container" aria-labelledby="product-request-title">
      <div class="buyers-main"><h2 id="product-request-title">Нет нужной модификации?</h2></div>
      <div class="buyers-action"><p>Изготовим по вашим параметрам или подберём аналог. Серия и ближайшая модель будут переданы инженеру вместе с запросом.</p><a class="button button-dark" href="/not-found-product/?q=<?= rawurlencode($arResult["NAME"]) ?>">Подобрать модификацию <svg class="arrow-icon arrow-icon-short" viewBox="0 0 24 16" aria-hidden="true"><path d="M1 8h18M14 3l5 5-5 5"/></svg></a></div>
    </section>

    <?php if ($arResult["HAS_SERIES_FAQ"]): ?>
    <section class="faq-section container series-block" aria-labelledby="product-faq-title">
      <div class="faq-intro"><h2 id="product-faq-title">Вопросы и ответы</h2><p>О моделях, совместимости и сроках поставки серии.</p><div class="faq-actions"><a class="button button-dark" href="/#request">Задать вопрос</a></div></div>
      <?php $GLOBALS["lbtechSeriesFaqFilter"] = ["PROPERTY_RELATED_SERIES" => (int) $arResult["ID"]]; ?>
      <?php $APPLICATION->IncludeComponent("bitrix:news.list", "faq", [
          "IBLOCK_TYPE" => "lbtech",
          "IBLOCK_ID" => $arResult["FAQ_IBLOCK_ID"],
          "NEWS_COUNT" => 5,
          "SORT_BY1" => "SORT",
          "SORT_ORDER1" => "ASC",
          "SORT_BY2" => "ID",
          "SORT_ORDER2" => "ASC",
          "FILTER_NAME" => "lbtechSeriesFaqFilter",
          "FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE", "ACTIVE_FROM"],
          "PROPERTY_CODE" => [],
          "DETAIL_URL" => "/#knowledge",
          "CHECK_DATES" => "Y",
          "CACHE_TYPE" => "A",
          "CACHE_TIME" => 3600,
          "CACHE_FILTER" => "Y",
          "CACHE_GROUPS" => "N",
          "SET_TITLE" => "N",
          "SET_BROWSER_TITLE" => "N",
          "SET_META_KEYWORDS" => "N",
          "SET_META_DESCRIPTION" => "N",
          "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
          "ADD_SECTIONS_CHAIN" => "N",
          "DISPLAY_TOP_PAGER" => "N",
          "DISPLAY_BOTTOM_PAGER" => "N",
          "DISPLAY_DATE" => "N",
          "DISPLAY_NAME" => "Y",
          "DISPLAY_PICTURE" => "Y",
          "DISPLAY_PREVIEW_TEXT" => "Y",
          "DISPLAY_PANEL" => "Y",
          "HIDE_LINK_WHEN_NO_DETAIL" => "Y",
          "STRICT_SECTION_CHECK" => "N",
          "ACTIVE_DATE_FORMAT" => "d.m.Y",
      ]); ?>
    </section>
    <?php endif; ?>

    <section class="series-block container" aria-labelledby="related-title">
      <div class="section-heading"><div><h2 id="related-title">Похожие серии и статьи</h2></div></div>
      <div class="series-group-heading">
        <h3>Серии из категории</h3>
        <div class="series-slider-controls" aria-label="Управление слайдером серий из категории"><button class="hero-slider-button" type="button" data-series-direction="previous" aria-label="Предыдущие серии" aria-controls="related-series-grid" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg></button><button class="hero-slider-button" type="button" data-series-direction="next" aria-label="Следующие серии" aria-controls="related-series-grid"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></button></div>
      </div>
      <?php $GLOBALS["lbtechRelatedSeriesFilter"] = ["!ID" => (int) $arResult["ID"]]; ?>
      <?php $APPLICATION->IncludeComponent("bitrix:catalog.section", "home-popular", [
          "IBLOCK_TYPE" => "lbtech",
          "IBLOCK_ID" => lbtechIblockId("catalog"),
          "SECTION_ID" => (int) $arResult["IBLOCK_SECTION_ID"],
          "INCLUDE_SUBSECTIONS" => "Y",
          "FILTER_NAME" => "lbtechRelatedSeriesFilter",
          "PROPERTY_CODE" => ["AVAILABILITY"],
          "PAGE_ELEMENT_COUNT" => 100,
          "SORT_BY1" => "SORT",
          "SORT_ORDER1" => "ASC",
          "CACHE_TYPE" => "A",
          "CACHE_TIME" => 3600,
          "CACHE_FILTER" => "Y",
          "CACHE_GROUPS" => "N",
          "DISPLAY_PANEL" => "Y",
          "DISPLAY_TOP_PAGER" => "N",
          "DISPLAY_BOTTOM_PAGER" => "N",
          "GRID_ID" => "related-series-grid",
          "ARIA_LABEL" => "Серии из категории",
          "SLIDER" => "Y",
      ]); ?>
      <div class="series-group-heading">
        <h3>Материалы базы знаний</h3>
        <a class="section-link" href="/knowledge/">Все материалы <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a>
      </div>
      <?php if ($arResult["HAS_RELATED_ARTICLES"]): ?>
      <?php $GLOBALS["lbtechRelatedArticlesFilter"] = ["PROPERTY_RELATED_SERIES" => (int) $arResult["ID"]]; ?>
      <?php $APPLICATION->IncludeComponent("bitrix:news.list", "home-articles", [
          "IBLOCK_TYPE" => "lbtech",
          "IBLOCK_ID" => $arResult["PUBLICATIONS_IBLOCK_ID"],
          "NEWS_COUNT" => 3,
          "DETAIL_URL" => "/knowledge/#ELEMENT_CODE#/",
          "SORT_BY1" => "SORT",
          "SORT_ORDER1" => "ASC",
          "SORT_BY2" => "ID",
          "SORT_ORDER2" => "ASC",
          "FILTER_NAME" => "lbtechRelatedArticlesFilter",
          "FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE", "ACTIVE_FROM"],
          "PROPERTY_CODE" => ["FORMAT", "READ_TIME"],
          "CHECK_DATES" => "Y",
          "CACHE_TYPE" => "A",
          "CACHE_TIME" => 3600,
          "CACHE_FILTER" => "Y",
          "CACHE_GROUPS" => "N",
          "SET_TITLE" => "N",
          "SET_BROWSER_TITLE" => "N",
          "SET_META_KEYWORDS" => "N",
          "SET_META_DESCRIPTION" => "N",
          "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
          "ADD_SECTIONS_CHAIN" => "N",
          "DISPLAY_TOP_PAGER" => "N",
          "DISPLAY_BOTTOM_PAGER" => "N",
          "DISPLAY_DATE" => "N",
          "DISPLAY_NAME" => "Y",
          "DISPLAY_PICTURE" => "Y",
          "DISPLAY_PREVIEW_TEXT" => "Y",
          "DISPLAY_PANEL" => "Y",
          "HIDE_LINK_WHEN_NO_DETAIL" => "Y",
          "STRICT_SECTION_CHECK" => "N",
          "ACTIVE_DATE_FORMAT" => "d.m.Y",
      ]); ?>
      <?php else: ?>
      <p>Материалы для этой серии пока не связаны.</p>
      <?php endif; ?>
    </section>

    <section class="series-block container" aria-labelledby="analogs-title">
      <div class="section-heading"><div><h2 id="analogs-title">Аналоги</h2></div></div>
      <?php if ($arResult["ANALOGS"]): ?>
      <div class="models-table-wrap" tabindex="0" role="region" aria-label="Аналоги <?= htmlspecialcharsbx($arResult["NAME"]) ?>">
        <table class="models-table">
          <thead><tr><th>Серия</th><th>Ключевые параметры</th><th>Отличие от текущей</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($arResult["ANALOGS"] as $analog): ?>
            <tr>
              <td data-label="Серия"><span class="model-id"><a class="analog-series" href="<?= htmlspecialcharsbx($analog["URL"]) ?>"><?= htmlspecialcharsbx($analog["NAME"]) ?></a><?php if ($analog["AVAILABILITY"] !== ""): ?><span class="stock-chip<?= in_array($analog["AVAILABILITY"], ["В наличии", "На складе"], true) ? "" : " stock-chip-order" ?>"><?= htmlspecialcharsbx($analog["AVAILABILITY"]) ?></span><?php endif; ?></span></td>
              <td data-label="Ключевые параметры"><?= htmlspecialcharsbx($analog["PARAMETERS"] ?: "—") ?></td>
              <td data-label="Отличие от текущей"><?= htmlspecialcharsbx($analog["DIFFERENCE"] ?: "—") ?></td>
              <td>
                <?php if ($analog["OFFER_ID"]): ?>
                <span class="model-buy"><span class="qty-stepper" hidden><button class="qty-step" type="button" data-step="-1" aria-label="Уменьшить количество">−</button><input class="model-quantity" type="number" value="1" min="1" max="99" aria-label="Количество <?= htmlspecialcharsbx($analog["NAME"]) ?>"><button class="qty-step" type="button" data-step="1" aria-label="Увеличить количество">+</button></span><button class="button model-add" type="button" data-model-add="<?= htmlspecialcharsbx($analog["NAME"]) ?>" data-offer-id="<?= $analog["OFFER_ID"] ?>" aria-pressed="false">В корзину</button></span>
                <?php else: ?>
                <a class="button button-dark" href="<?= htmlspecialcharsbx($analog["ACTION_URL"]) ?>"><?= htmlspecialcharsbx($analog["ACTION_TEXT"]) ?></a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
      <p>Аналоги для этой серии пока не связаны.</p>
      <?php endif; ?>
    </section>
