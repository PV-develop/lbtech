<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ITEMS"])) {
    return;
}
$gridId = array_key_exists("GRID_ID", $arParams) ? (string) $arParams["GRID_ID"] : "series-grid";
$gridClass = trim("series-grid " . (string) ($arParams["GRID_CLASS"] ?? ""));
$ariaLabel = (string) ($arParams["ARIA_LABEL"] ?? "Популярные позиции");
$slider = ($arParams["SLIDER"] ?? "Y") === "Y";
?>
<div class="<?= $gridClass ?>"<?= $gridId !== "" ? ' id="' . htmlspecialcharsbx($gridId) . '"' : "" ?><?= $slider ? ' role="region" aria-roledescription="слайдер"' : "" ?> aria-label="<?= htmlspecialcharsbx($ariaLabel) ?>" tabindex="0">
<?php foreach ($arResult["ITEMS"] as $item):
    $this->AddEditAction($item["ID"], $item["EDIT_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($item["ID"], $item["DELETE_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
    $picture = $item["PREVIEW_PICTURE"] ?? [];
    $availability = $item["PROPERTIES"]["AVAILABILITY"]["VALUE_ENUM"] ?? $item["PROPERTIES"]["AVAILABILITY"]["VALUE"] ?? "Не в наличии";
    $stockClass = $availability === "В наличии" ? "in-stock" : "out-stock";
    $material = $item["PROPERTIES"]["MATERIAL"] ?? [];
    $materialKey = $material["VALUE_XML_ID"] ?? "";
    if ($materialKey === "" && isset($material["VALUE_ENUM"])) {
        $materialKey = ["N-BK7" => "bk7", "Кварц" => "quartz", "CaF₂" => "caf2"][$material["VALUE_ENUM"]] ?? "";
    }
?>
    <article class="product-card" id="<?= $this->GetEditAreaId($item["ID"]) ?>"<?= $materialKey !== "" ? ' data-series-item data-material="' . htmlspecialcharsbx($materialKey) . '"' : "" ?>>
        <a class="product-image" href="<?= $item["DETAIL_PAGE_URL"] ?>">
            <?php if (!empty($picture["SRC"])): ?><img src="<?= $picture["SRC"] ?>" alt="<?= htmlspecialcharsbx($picture["ALT"] ?: $item["~NAME"]) ?>" width="<?= (int) ($picture["WIDTH"] ?: 800) ?>" height="<?= (int) ($picture["HEIGHT"] ?: 600) ?>" loading="lazy"><?php endif; ?>
            <span class="stock-status <?= $stockClass ?>"><?= $availability ?></span>
        </a>
        <div class="product-info">
            <h3><a href="<?= $item["DETAIL_PAGE_URL"] ?>"><?= $item["NAME"] ?></a></h3>
            <div class="product-bottom"><span class="product-price">Цена по запросу</span><a href="<?= $item["DETAIL_PAGE_URL"] ?>">Подробнее <svg viewBox="0 0 14 14" aria-hidden="true"><path d="M4 10 10 4M6 4h4v4"/></svg></a></div>
        </div>
    </article>
<?php endforeach; ?>
</div>
