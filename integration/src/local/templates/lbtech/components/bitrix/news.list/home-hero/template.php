<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ITEMS"])) {
    return;
}
$first = $arResult["ITEMS"][0];
?>
<div class="hero-media" aria-label="Галерея оптического оборудования">
    <div class="hero-slides" aria-live="polite">
<?php foreach ($arResult["ITEMS"] as $index => $item):
    $this->AddEditAction($item["ID"], $item["EDIT_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($item["ID"], $item["DELETE_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
    $picture = $item["PREVIEW_PICTURE"];
?>
        <img class="hero-slide<?= $index === 0 ? " is-active" : "" ?>" id="<?= $this->GetEditAreaId($item["ID"]) ?>" src="<?= $picture["SRC"] ?>" alt="<?= htmlspecialcharsbx($picture["ALT"] ?: $item["~NAME"]) ?>" width="<?= (int) $picture["WIDTH"] ?>" height="<?= (int) $picture["HEIGHT"] ?>" data-title="<?= htmlspecialcharsbx($item["~NAME"]) ?>" data-description="<?= htmlspecialcharsbx($item["~PREVIEW_TEXT"]) ?>">
<?php endforeach; ?>
    </div>
    <div class="hero-media-caption" aria-live="polite">
        <strong><?= $first["NAME"] ?></strong>
        <span><?= $first["PREVIEW_TEXT"] ?></span>
    </div>
    <div class="hero-slider-controls" aria-label="Управление галереей">
        <button class="hero-slider-button" type="button" data-slide-direction="previous" aria-label="Предыдущее изображение"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg></button>
        <button class="hero-slider-button" type="button" data-slide-direction="next" aria-label="Следующее изображение"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></button>
    </div>
</div>
