<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

Bitrix\Main\Loader::includeModule("iblock");
$catalogId = lbtechIblockId("catalog");
$offersId = lbtechIblockId("catalog_offers");
$arResult["LBTEX_ITEMS"] = [];
$arResult["LBTEX_SECTIONS"] = [];

foreach ($arResult["CATEGORIES"] as $category) {
    foreach ($category["ITEMS"] as $item) {
        if (($item["MODULE_ID"] ?? "") !== "iblock") {
            continue;
        }
        $iblockId = (int) $item["PARAM2"];
        $itemId = (string) $item["ITEM_ID"];
        if ($iblockId === $catalogId && str_starts_with($itemId, "S")) {
            $section = CIBlockSection::GetList([], ["IBLOCK_ID" => $catalogId, "ID" => (int) substr($itemId, 1), "ACTIVE" => "Y"], false, ["ID", "NAME", "IBLOCK_ID", "UF_IMAGE"])->Fetch();
            if (!$section) {
                continue;
            }
            $codes = [];
            $chain = CIBlockSection::GetNavChain($catalogId, $section["ID"]);
            while ($parent = $chain->Fetch()) {
                $codes[] = $parent["CODE"];
            }
            $arResult["LBTEX_SECTIONS"][] = [
                "NAME" => $section["NAME"],
                "URL" => "/catalog/" . implode("/", $codes) . "/",
                "IMAGE" => $section["UF_IMAGE"] ? CFile::GetPath($section["UF_IMAGE"]) : "",
            ];
            continue;
        }
        if ($iblockId === $catalogId) {
            $series = CIBlockElement::GetList([], ["IBLOCK_ID" => $catalogId, "ID" => (int) $itemId, "ACTIVE" => "Y"], false, ["nTopCount" => 1], ["ID", "NAME", "IBLOCK_SECTION_ID"])->Fetch();
            if ($series) {
                $arResult["LBTEX_ITEMS"][] = ["NAME" => $item["NAME"], "URL" => lbtechSeriesUrl((int) $series["IBLOCK_SECTION_ID"], $series["NAME"])];
            }
            continue;
        }
        if ($iblockId === $offersId) {
            $offer = CIBlockElement::GetList([], ["IBLOCK_ID" => $offersId, "ID" => (int) $itemId, "ACTIVE" => "Y"], false, ["nTopCount" => 1], ["ID", "NAME"])->Fetch();
            if (!$offer) {
                continue;
            }
            $link = CIBlockElement::GetProperty($offersId, $offer["ID"], "SORT", "ASC", ["CODE" => "CML2_LINK"])->Fetch();
            $series = $link ? CIBlockElement::GetList([], ["IBLOCK_ID" => $catalogId, "ID" => (int) $link["VALUE"], "ACTIVE" => "Y"], false, ["nTopCount" => 1], ["ID", "NAME", "IBLOCK_SECTION_ID"])->Fetch() : null;
            if ($series) {
                $arResult["LBTEX_ITEMS"][] = ["NAME" => $item["NAME"], "URL" => lbtechSeriesUrl((int) $series["IBLOCK_SECTION_ID"], $series["NAME"]) . "#models"];
            }
        }
    }
}
