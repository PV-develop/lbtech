<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
$search = $arResult["LBTEX"];
$query = trim((string) ($arResult["REQUEST"]["ORIGINAL_QUERY"] ?? $arResult["REQUEST"]["QUERY"] ?? ""));
$productCount = count($search["PRODUCTS"]);
$sectionCount = count($search["SECTIONS"]);
$articleCount = count($search["ARTICLE_IDS"]);
?>
<section class="page-hero container" aria-labelledby="page-title">
  <div class="page-title-row">
    <h1 id="page-title"><?= $query !== "" ? "Результаты поиска по запросу «<span id=\"search-query\">" . htmlspecialcharsbx($query) . "</span>»" : "Поиск по каталогу" ?></h1>
    <?php if ($query !== ""): ?>
    <span class="page-count">Найдено: <?= $productCount ?> <?= lbtechPlural($productCount, "товар", "товара", "товаров") ?> · <?= $sectionCount ?> <?= lbtechPlural($sectionCount, "раздел", "раздела", "разделов") ?> · <?= $articleCount ?> <?= lbtechPlural($articleCount, "статья", "статьи", "статей") ?></span>
    <?php endif; ?>
  </div>
</section>

<section class="catalog-search container" aria-label="Строка запроса">
  <form class="catalog-search-form" action="/search/" role="search">
    <input type="search" name="q" value="<?= htmlspecialcharsbx($query) ?>" aria-label="Поисковый запрос" required>
    <input type="hidden" name="how" value="r">
    <?php if (($_GET["type"] ?? "") === "articles"): ?><input type="hidden" name="type" value="articles"><?php endif; ?>
    <button class="button button-primary" type="submit">Найти</button>
  </form>
</section>

<?php if ($arResult["ERROR_CODE"]): ?>
<section class="internal-section container"><p><?= htmlspecialcharsbx($arResult["ERROR_TEXT"]) ?></p></section>
<?php endif; ?>

<?php if ($search["ANALOGS"]): ?>
<section class="internal-section container" id="search-analog" aria-labelledby="analog-title">
  <div class="section-heading"><div><h2 id="analog-title">Совпадение по артикулу</h2></div></div>
  <p class="filter-result-meta">Соответствие Thorlabs из каталога — проверьте параметры и посадку перед добавлением в заявку.</p>
  <div class="models-table-wrap" tabindex="0" role="region" aria-label="Совпадение по артикулу <?= htmlspecialcharsbx($query) ?>">
    <table class="models-table">
      <thead><tr><th>Модель</th><th>Ключевые параметры</th><th>Аналог Thorlabs</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($search["ANALOGS"] as $product): ?>
        <tr>
          <td data-label="Модель"><span class="model-id"><a class="analog-series" href="<?= htmlspecialcharsbx($product["URL"]) ?>"><?= htmlspecialcharsbx($product["NAME"]) ?></a><?php if ($product["STOCK"] !== ""): ?><span class="stock-chip<?= $product["STOCK_KEY"] === "in" ? "" : " stock-chip-order" ?>"><?= htmlspecialcharsbx($product["STOCK"]) ?></span><?php endif; ?></span></td>
          <td data-label="Ключевые параметры"><?= htmlspecialcharsbx($product["PARAMETERS"] ?: "—") ?></td>
          <td data-label="Аналог Thorlabs"><?= htmlspecialcharsbx($product["THORLABS"]) ?></td>
          <td><span class="model-buy"><span class="qty-stepper" hidden><button class="qty-step" type="button" data-step="-1" aria-label="Уменьшить количество">−</button><input class="model-quantity" type="number" value="1" min="1" max="99" aria-label="Количество <?= htmlspecialcharsbx($product["NAME"]) ?>"><button class="qty-step" type="button" data-step="1" aria-label="Увеличить количество">+</button></span><button class="button model-add" type="button" data-model-add="<?= htmlspecialcharsbx($product["NAME"]) ?>" data-offer-id="<?= $product["OFFER_ID"] ?>" aria-pressed="false">В корзину</button></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>

<?php if ($search["TOTAL"] > 0): ?>
<section class="internal-section container" aria-label="Результаты по типам">
  <div class="parameter-filters" role="tablist" aria-label="Типы результатов">
    <button class="parameter-filter" id="search-tab-products" type="button" role="tab" data-search-tab="products" aria-selected="true" aria-controls="search-panel-products">Товары</button>
    <button class="parameter-filter" id="search-tab-sections" type="button" role="tab" data-search-tab="sections" aria-selected="false" aria-controls="search-panel-sections" tabindex="-1">Разделы</button>
    <button class="parameter-filter" id="search-tab-articles" type="button" role="tab" data-search-tab="articles" aria-selected="false" aria-controls="search-panel-articles" tabindex="-1">Статьи</button>
  </div>

  <div class="search-results-panel" id="search-panel-products" role="tabpanel" aria-labelledby="search-tab-products" data-search-panel="products">
    <?php if ($productCount): ?>
    <div class="parameter-filters filter-chips" aria-label="Фильтры товаров">
      <div class="filter-chip" data-filter-chip data-filter-key="direction" data-filter-name="Направление">
        <button class="filter-chip-toggle" type="button" aria-expanded="false" aria-controls="search-chip-direction"><span class="filter-chip-label">Направление</span><svg class="filter-chip-chevron" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5"/></svg></button>
        <button class="filter-chip-clear" type="button" aria-label="Сбросить фильтр по направлению" hidden></button>
        <div class="filter-chip-dropdown" id="search-chip-direction" hidden>
          <?php foreach ($search["DIRECTIONS"] as $code => $name): ?>
          <label class="filter-chip-option"><input type="checkbox" value="<?= htmlspecialcharsbx($code) ?>" data-label="<?= htmlspecialcharsbx($name) ?>"><span><?= htmlspecialcharsbx($name) ?></span></label>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="filter-chip" data-filter-chip data-filter-key="stock" data-filter-name="Наличие">
        <button class="filter-chip-toggle" type="button" aria-expanded="false" aria-controls="search-chip-stock"><span class="filter-chip-label">Наличие</span><svg class="filter-chip-chevron" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5"/></svg></button>
        <button class="filter-chip-clear" type="button" aria-label="Сбросить фильтр по наличию" hidden></button>
        <div class="filter-chip-dropdown" id="search-chip-stock" hidden>
          <label class="filter-chip-option"><input type="checkbox" value="in" data-label="В наличии"><span>В наличии</span></label>
          <label class="filter-chip-option"><input type="checkbox" value="out" data-label="Под заказ"><span>Под заказ</span></label>
        </div>
      </div>
      <?php if ($search["DIAMETERS"]): ?>
      <div class="filter-chip" data-filter-chip data-filter-key="diameter" data-filter-name="Диаметр">
        <button class="filter-chip-toggle" type="button" aria-expanded="false" aria-controls="search-chip-diameter"><span class="filter-chip-label">Диаметр</span><svg class="filter-chip-chevron" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5"/></svg></button>
        <button class="filter-chip-clear" type="button" aria-label="Сбросить фильтр по диаметру" hidden></button>
        <div class="filter-chip-dropdown" id="search-chip-diameter" hidden>
          <?php foreach ($search["DIAMETERS"] as $diameter): ?>
          <label class="filter-chip-option"><input type="checkbox" value="<?= htmlspecialcharsbx($diameter) ?>" data-label="Ø <?= htmlspecialcharsbx($diameter) ?> мм"><span>Ø <?= htmlspecialcharsbx($diameter) ?> мм</span></label>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
    <p class="filter-result-meta" id="search-filter-meta" aria-live="polite">Показано товаров: <?= $productCount ?></p>
    <div class="series-grid">
      <?php foreach ($search["PRODUCTS"] as $index => $product): ?>
      <article class="product-card" data-search-product data-direction="<?= htmlspecialcharsbx($product["DIRECTION"]) ?>" data-stock="<?= $product["STOCK_KEY"] ?>" data-diameter="<?= htmlspecialcharsbx($product["DIAMETER"]) ?>">
        <a class="product-image" href="<?= htmlspecialcharsbx($product["URL"]) ?>">
          <?php if ($product["IMAGE"]): ?><img src="<?= htmlspecialcharsbx($product["IMAGE"]["SRC"]) ?>" alt="<?= htmlspecialcharsbx($product["ALT"]) ?>" width="<?= (int) $product["IMAGE"]["WIDTH"] ?>" height="<?= (int) $product["IMAGE"]["HEIGHT"] ?>"<?= $index > 0 ? " loading=\"lazy\"" : "" ?>><?php endif; ?>
          <?php if ($product["STOCK"] !== ""): ?><span class="stock-status <?= $product["STOCK_KEY"] === "in" ? "in-stock" : "out-stock" ?>"><?= htmlspecialcharsbx($product["STOCK"]) ?></span><?php endif; ?>
        </a>
        <div class="product-info"><h3><a href="<?= htmlspecialcharsbx($product["URL"]) ?>"><?= htmlspecialcharsbx($product["NAME"]) ?></a></h3><div class="product-bottom"><span class="product-price">Цена по запросу</span><a href="<?= htmlspecialcharsbx($product["URL"]) ?>">Подробнее <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div></div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p>По этому запросу товары не найдены.</p>
    <?php endif; ?>
  </div>

  <div class="search-results-panel" id="search-panel-sections" role="tabpanel" aria-labelledby="search-tab-sections" data-search-panel="sections" hidden>
    <?php if ($sectionCount): ?>
    <div class="catalog-secondary">
      <?php foreach ($search["SECTIONS"] as $section): ?>
      <a href="<?= htmlspecialcharsbx($section["URL"]) ?>"><svg class="catalog-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/></svg><span class="secondary-copy"><strong><?= htmlspecialcharsbx($section["NAME"]) ?></strong><small><?= $section["COUNT"] ?> <?= lbtechPlural($section["COUNT"], "позиция", "позиции", "позиций") ?></small></span><span class="secondary-arrow card-arrow"><svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></span></a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p>По этому запросу разделы не найдены.</p>
    <?php endif; ?>
  </div>

  <div class="search-results-panel" id="search-panel-articles" role="tabpanel" aria-labelledby="search-tab-articles" data-search-panel="articles" hidden>
    <?php if ($articleCount): ?>
    <?php $GLOBALS["lbtechSearchArticlesFilter"] = ["ID" => $search["ARTICLE_IDS"]]; ?>
    <?php $APPLICATION->IncludeComponent("bitrix:news.list", "home-articles", [
        "IBLOCK_TYPE" => "lbtech",
        "IBLOCK_ID" => lbtechIblockId("publications"),
        "NEWS_COUNT" => 50,
        "SORT_BY1" => "SORT",
        "SORT_ORDER1" => "ASC",
        "SORT_BY2" => "ID",
        "SORT_ORDER2" => "ASC",
        "FILTER_NAME" => "lbtechSearchArticlesFilter",
        "FIELD_CODE" => ["NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE"],
        "PROPERTY_CODE" => ["FORMAT", "READ_TIME"],
        "DETAIL_URL" => "/knowledge/#ELEMENT_CODE#/",
        "CHECK_DATES" => "Y",
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => 3600,
        "CACHE_FILTER" => "Y",
        "CACHE_GROUPS" => "N",
        "SET_TITLE" => "N",
        "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
        "ADD_SECTIONS_CHAIN" => "N",
        "DISPLAY_TOP_PAGER" => "N",
        "DISPLAY_BOTTOM_PAGER" => "N",
        "DISPLAY_DATE" => "N",
        "DISPLAY_PANEL" => "Y",
        "HIDE_LINK_WHEN_NO_DETAIL" => "Y",
        "STRICT_SECTION_CHECK" => "N",
    ]); ?>
    <?php else: ?>
    <p>По этому запросу статьи не найдены.</p>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="filter-empty container internal-section" id="search-empty" aria-labelledby="empty-title"<?= $search["TOTAL"] > 0 ? " hidden" : "" ?>>
  <h3 id="empty-title">Ничего не нашли?</h3>
  <p>Найдём позицию, подберём аналог или изготовим по параметрам. Опишите искомую позицию в заявке инженеру.</p>
  <a class="button button-primary" id="search-empty-link" href="/not-found-product/?q=<?= rawurlencode($query) ?>">Найти с инженером</a>
</section>
