<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
if (empty($arResult["ITEMS"])) {
    return;
}
?>
<div class="faq-list">
<?php foreach ($arResult["ITEMS"] as $index => $item):
    $this->AddEditAction($item["ID"], $item["EDIT_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($item["ID"], $item["DELETE_LINK"], CIBlock::GetArrayByID($item["IBLOCK_ID"], "ELEMENT_DELETE"), ["CONFIRM" => GetMessage("DELETE_CONFIRM")]);
?>
    <details id="<?= $this->GetEditAreaId($item["ID"]) ?>"<?= $index === 0 ? " open" : "" ?>>
        <summary><span><?= $item["NAME"] ?></span><span class="faq-icon" aria-hidden="true"></span></summary>
        <p><?= $item["PREVIEW_TEXT"] ?></p>
    </details>
<?php endforeach; ?>
</div>
