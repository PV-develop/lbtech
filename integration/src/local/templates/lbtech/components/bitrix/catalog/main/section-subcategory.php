<?php $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", ["START_FROM" => 0, "PATH" => "", "SITE_ID" => SITE_ID]); ?>
    <section class="page-hero container" aria-labelledby="page-title"><div class="page-title-row"><h1 id="page-title"><?php $APPLICATION->ShowTitle(false); ?></h1><span class="page-count"><?= lbtechSectionElementCount(lbtechCurrentSectionId($arResult)) ?> <?= lbtechPlural(lbtechSectionElementCount(lbtechCurrentSectionId($arResult)), "позиция", "позиции", "позиций") ?></span></div><p>Модели для фокусировки коллимированного излучения. Выберите диаметр, фокусное расстояние, материал и покрытие.</p></section>

    <section class="internal-section container" aria-labelledby="models-title"><div class="section-heading"><div><h2 id="models-title">Выбор модели</h2></div></div>
      <div class="parameter-filters filter-chips" aria-label="Фильтры моделей">
        <div class="filter-chip" data-filter-chip data-filter-key="diameter" data-filter-name="Диаметр">
          <button class="filter-chip-toggle" type="button" aria-expanded="false" aria-controls="filter-chip-diameter"><span class="filter-chip-label">Диаметр</span><svg class="filter-chip-chevron" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5"/></svg></button>
          <button class="filter-chip-clear" type="button" aria-label="Сбросить фильтр по диаметру" hidden></button>
          <div class="filter-chip-dropdown" id="filter-chip-diameter" hidden>
            <label class="filter-chip-option"><input type="checkbox" value="25.4" data-label="Ø 25,4 мм"><span>Ø 25,4 мм</span></label>
            <label class="filter-chip-option"><input type="checkbox" value="50" data-label="Ø 50 мм"><span>Ø 50 мм</span></label>
          </div>
        </div>
        <div class="filter-chip" data-filter-chip data-filter-key="material" data-filter-name="Материал">
          <button class="filter-chip-toggle" type="button" aria-expanded="false" aria-controls="filter-chip-material"><span class="filter-chip-label">Материал</span><svg class="filter-chip-chevron" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5"/></svg></button>
          <button class="filter-chip-clear" type="button" aria-label="Сбросить фильтр по материалу" hidden></button>
          <div class="filter-chip-dropdown" id="filter-chip-material" hidden>
            <label class="filter-chip-option"><input type="checkbox" value="bk7" data-label="N-BK7"><span>N-BK7</span></label>
            <label class="filter-chip-option"><input type="checkbox" value="quartz" data-label="Кварц"><span>Кварц</span></label>
          </div>
        </div>
      </div>
      <p class="filter-result-meta" id="model-filter-meta" aria-live="polite"><?php
$modelGroups = lbtechSectionModelGroups(lbtechCurrentSectionId($arResult));
$modelCount = array_sum(array_map(static fn($group) => count($group["MODELS"]), $modelGroups));
?>Показано моделей: <?= $modelCount ?></p>

      <?php
if (defined("BX_COMP_MANAGED_CACHE")) {
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . lbtechIblockId("catalog"));
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . lbtechIblockId("catalog_offers"));
}
?>
<?php foreach ($modelGroups as $seriesGroup): ?>
      <div class="series-group"><div class="series-group-heading"><h3>Серия <?= $seriesGroup["NAME"] ?></h3><a class="section-link" href="<?= $seriesGroup["URL"] ?>">Карточка серии <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div><div class="models-table-wrap" tabindex="0" role="region" aria-label="Модели серии <?= htmlspecialcharsbx($seriesGroup["NAME"]) ?>"><table class="models-table"><thead><tr><th>Артикул</th><th>Ø</th><th>f</th><th>Материал</th><th>Thorlabs</th><th></th></tr></thead><tbody>
        <?php foreach ($seriesGroup["MODELS"] as $model): ?>
        <tr data-model-row data-diameter="<?= $model["DIAMETER"] ?>" data-material="<?= $model["MATERIAL_KEY"] ?>" data-wave-min="<?= $model["WAVE_MIN"] ?>" data-wave-max="<?= $model["WAVE_MAX"] ?>"><td data-label="Артикул"><span class="model-id"><button class="model-article" type="button" data-copy="<?= $model["ARTICLE"] ?>"><?= $model["ARTICLE"] ?></button><span class="stock-chip<?= $model["STOCK_TEXT"] === "На складе" ? "" : " stock-chip-order" ?>"><?= $model["STOCK_TEXT"] ?></span></span></td><td data-label="Ø"><?= str_replace(".", ",", $model["DIAMETER"]) ?> мм</td><td data-label="f"><?= $model["FOCAL"] ?> мм</td><td data-label="Материал"><?= $model["MATERIAL"] ?></td><td data-label="Thorlabs"><?= $model["THORLABS"] ?></td><td><span class="model-buy"><span class="qty-stepper" hidden><button class="qty-step" type="button" data-step="-1" aria-label="Уменьшить количество">−</button><input class="model-quantity" type="number" value="1" min="1" max="99" aria-label="Количество <?= $model["ARTICLE"] ?>"><button class="qty-step" type="button" data-step="1" aria-label="Увеличить количество">+</button></span><button class="button model-add" type="button" data-model-add="<?= $model["ARTICLE"] ?>" data-offer-id="<?= $model["ID"] ?>" aria-pressed="false">В корзину</button></span></td></tr>
        <?php endforeach; ?>
      </tbody></table></div></div>
<?php endforeach; ?>


      <p class="copy-feedback" id="copy-feedback" aria-live="polite"></p>
      <div class="filter-empty" id="model-filter-empty" hidden><h3>Подходящих моделей не найдено</h3><p>Измените параметры или отправьте запрос на нестандартную линзу.</p></div>
    </section>

    <section class="internal-section container tools-split" aria-label="Инструменты подбора"><div class="wavelength-tool"><div><h3 id="wavelength-title">Подбор по длине волны</h3><p>Введите рабочую длину волны — останутся модели с подходящим диапазоном покрытия.</p><p class="custom-size-feedback" id="wavelength-feedback" aria-live="polite"></p></div><form class="wavelength-form" id="wavelength-form"><label><input id="wavelength-value" type="number" min="190" max="20000" placeholder=" "><span>Длина волны, нм</span></label><button class="button button-primary" type="submit">Подобрать</button></form></div><div class="custom-size-card"><h3 id="custom-size-title">Нет нужного размера?</h3><p>Укажите параметры — они будут переданы в форму запроса на изготовление или подбор аналога.</p><form class="custom-size-form" id="custom-size-form" action="/not-found-product/" method="get"><input type="hidden" name="scenario" value="parameters"><input type="hidden" name="type" value="Линза"><label><input type="number" name="diameter" min="1" required placeholder=" "><span>Диаметр, мм</span></label><label><input type="number" name="focal" min="1" required placeholder=" "><span>Фокусное, мм</span></label><label class="custom-size-select"><select name="material" required aria-label="Материал"><option value="">Выберите материал</option><option>N-BK7</option><option>Кварц</option><option>CaF₂</option></select></label><button class="button button-primary" type="submit">Рассчитать</button></form><p class="custom-size-feedback" id="custom-size-feedback" aria-live="polite"></p></div></section>

    <section class="internal-section container series-description" aria-labelledby="description-title"><div class="section-heading"><div><h2 id="description-title">Описание подкатегории</h2></div></div><p>Плосковыпуклые линзы имеют одну плоскую и одну выпуклую поверхность. Они применяются для фокусировки параллельного пучка и формирования изображения при бесконечном или большом расстоянии до объекта.</p><table class="specs-table"><tbody><tr><th scope="row">Диаметры</th><td>25,4 и 50 мм</td></tr><tr><th scope="row">Фокусные расстояния</th><td>50–250 мм</td></tr><tr><th scope="row">Материалы</th><td>N-BK7 и кварц</td></tr><tr><th scope="row">Диапазоны покрытий</th><td>UV, VIS и NIR</td></tr></tbody></table></section>

    <?php $guide = CIBlockElement::GetList(["SORT" => "ASC"], ["IBLOCK_ID" => lbtechIblockId("publications"), "ACTIVE" => "Y", "PROPERTY_RELATED_SECTIONS" => lbtechCurrentSectionId($arResult)], false, ["nTopCount" => 1], ["ID", "CODE"])->Fetch(); ?>
<section class="internal-section container" aria-labelledby="choice-title"><div class="choice-note"><h3 id="choice-title">Как выбрать — короткая памятка</h3><p>Сначала определите рабочую длину волны и размер пучка, затем выберите фокусное расстояние и диаметр. Для широкого спектра проверьте диапазон покрытия и материал.</p><a class="button button-secondary" href="<?= $guide && $guide["CODE"] ? "/knowledge/" . $guide["CODE"] . "/" : "/knowledge/" ?>">Открыть гайд <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div></section>

    <?php
$currentSection = CIBlockSection::GetList([], ["IBLOCK_ID" => lbtechIblockId("catalog"), "ID" => lbtechCurrentSectionId($arResult)], false, ["ID", "IBLOCK_SECTION_ID"])->Fetch();
$relatedSectionIds = array_filter([(int) ($currentSection["IBLOCK_SECTION_ID"] ?? 0)]);
$optomechanics = CIBlockSection::GetList([], ["IBLOCK_ID" => lbtechIblockId("catalog"), "CODE" => "optomechanics"], false, ["ID"])->Fetch();
if ($optomechanics) {
    $relatedSectionIds[] = (int) $optomechanics["ID"];
}
$relatedSectionIds = array_values(array_unique($relatedSectionIds));
$GLOBALS["lbtechRelatedSectionsFilter"] = ["ID" => $relatedSectionIds];
?>
<section class="internal-section container" aria-labelledby="related-title"><div class="section-heading"><div><h2 id="related-title">Сопутствующие разделы</h2></div></div><?php $APPLICATION->IncludeComponent("bitrix:catalog.section.list", "secondary", [
    "IBLOCK_TYPE" => "lbtech",
    "IBLOCK_ID" => lbtechIblockId("catalog"),
    "SECTION_ID" => 0,
    "TOP_DEPTH" => 2,
    "SECTION_FIELDS" => ["ID", "NAME", "CODE", "SORT"],
    "SECTION_USER_FIELDS" => ["UF_ICON"],
    "FILTER_NAME" => "lbtechRelatedSectionsFilter",
    "COUNT_ELEMENTS" => "N",
    "CACHE_TYPE" => "A",
    "CACHE_TIME" => 3600,
    "CACHE_FILTER" => "Y",
    "CACHE_GROUPS" => "N",
    "DISPLAY_PANEL" => "Y",
    "ADD_SECTIONS_CHAIN" => "N",
    "SHOW_PARENT_NAME" => "N",
    "HIDE_SECTION_NAME" => "N",
    "SHOW_ALL_LINK" => "N",
    "ALL_URL" => "/catalog/",
    "ALL_LABEL" => "Все направления",
], $component); ?></section>

    <?php $relatedDescription = "О выборе плосковыпуклых линз."; include __DIR__ . "/related-faq.php"; ?>