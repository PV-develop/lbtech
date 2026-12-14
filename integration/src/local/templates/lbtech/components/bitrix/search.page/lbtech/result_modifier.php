<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

Bitrix\Main\Loader::includeModule("iblock");

$catalogId = lbtechIblockId("catalog");
$offersId = lbtechIblockId("catalog_offers");
$publicationsId = lbtechIblockId("publications");
$query = trim((string) ($arResult["REQUEST"]["QUERY"] ?? ""));
$arResult["LBTEX"] = [
    "PRODUCTS" => [],
    "SECTIONS" => [],
    "ARTICLE_IDS" => [],
    "ANALOGS" => [],
    "DIRECTIONS" => [],
    "DIAMETERS" => [],
];

$propertyValue = static function (array $property, string $fallback = ""): string {
    $value = $property["VALUE_ENUM"] ?? $property["VALUE"] ?? $fallback;
    if (is_array($value)) {
        $value = reset($value);
    }
    return is_scalar($value) ? (string) $value : $fallback;
};
$sectionContext = static function (int $iblockId, int $sectionId): array {
    $context = ["DIRECTION" => "", "DIRECTION_NAME" => "", "URL" => ""];
    $codes = [];
    $chain = CIBlockSection::GetNavChain($iblockId, $sectionId);
    while ($section = $chain->Fetch()) {
        if (!$context["DIRECTION"]) {
            $context["DIRECTION"] = $section["CODE"];
            $context["DIRECTION_NAME"] = $section["NAME"];
        }
        $codes[] = $section["CODE"];
    }
    $context["URL"] = "/catalog/" . implode("/", $codes) . "/";
    return $context;
};
$seriesCache = [];
$getSeries = static function (int $seriesId) use (&$seriesCache, $catalogId): array {
    if (!array_key_exists($seriesId, $seriesCache)) {
        $seriesCache[$seriesId] = CIBlockElement::GetList([], [
            "IBLOCK_ID" => $catalogId,
            "ID" => $seriesId,
            "ACTIVE" => "Y",
        ], false, ["nTopCount" => 1], ["ID", "NAME", "IBLOCK_SECTION_ID", "PREVIEW_PICTURE"])->Fetch() ?: [];
    }
    return $seriesCache[$seriesId];
};
$picture = static function ($pictureId): array {
    if (!(int) $pictureId) {
        return [];
    }
    $resized = CFile::ResizeImageGet((int) $pictureId, ["width" => 900, "height" => 700], BX_RESIZE_IMAGE_PROPORTIONAL, true);
    return $resized ? ["SRC" => $resized["src"], "WIDTH" => $resized["width"], "HEIGHT" => $resized["height"]] : [];
};
$availability = static function (int $seriesId) use ($catalogId, $propertyValue): string {
    $row = CIBlockElement::GetProperty($catalogId, $seriesId, "SORT", "ASC", ["CODE" => "AVAILABILITY"])->Fetch();
    return $propertyValue($row ?: []);
};

$resultType = (string) ($_GET["type"] ?? "");
foreach ($arResult["SEARCH"] as $item) {
    if ($item["MODULE_ID"] !== "iblock") {
        continue;
    }
    $iblockId = (int) $item["PARAM2"];
    if ($resultType === "articles" && $iblockId !== $publicationsId) {
        continue;
    }
    $itemId = (string) $item["ITEM_ID"];
    if ($iblockId === $catalogId && str_starts_with($itemId, "S")) {
        $sectionId = (int) substr($itemId, 1);
        $section = CIBlockSection::GetList([], ["IBLOCK_ID" => $catalogId, "ID" => $sectionId, "ACTIVE" => "Y"], false, ["ID", "NAME"])->Fetch();
        if (!$section) {
            continue;
        }
        $context = $sectionContext($catalogId, $sectionId);
        $arResult["LBTEX"]["SECTIONS"][] = [
            "NAME" => $section["NAME"],
            "URL" => $context["URL"],
            "COUNT" => lbtechSectionElementCount($sectionId),
        ];
        continue;
    }
    if ($iblockId === $publicationsId) {
        $arResult["LBTEX"]["ARTICLE_IDS"][] = (int) $itemId;
        continue;
    }
    if ($iblockId !== $catalogId && $iblockId !== $offersId) {
        continue;
    }

    $isOffer = $iblockId === $offersId;
    if ($isOffer) {
        $offer = CIBlockElement::GetList([], ["IBLOCK_ID" => $offersId, "ID" => (int) $itemId, "ACTIVE" => "Y"], false, ["nTopCount" => 1], ["ID", "IBLOCK_ID", "NAME"])->Fetch();
        if (!$offer) {
            continue;
        }
        $properties = [];
        $propertyRows = CIBlockElement::GetProperty($offersId, $offer["ID"]);
        while ($property = $propertyRows->Fetch()) {
            $properties[$property["CODE"]] = $property;
        }
        $seriesId = (int) $propertyValue($properties["CML2_LINK"] ?? []);
        $series = $getSeries($seriesId);
        if (!$series) {
            continue;
        }
        $context = $sectionContext($catalogId, (int) $series["IBLOCK_SECTION_ID"]);
        $diameter = $propertyValue($properties["DIAMETER"] ?? []);
        $focal = $propertyValue($properties["FOCAL"] ?? []);
        $material = $propertyValue($properties["MATERIAL"] ?? []);
        $parameters = array_values(array_filter([
            $diameter !== "" ? "Ø " . $diameter . " мм" : "",
            $focal !== "" ? "f " . $focal . " мм" : "",
            $material,
        ]));
        $stock = $propertyValue($properties["STOCK_TEXT"] ?? []);
        $thorlabs = $propertyValue($properties["THORLABS"] ?? []);
        $product = [
            "ID" => (int) $offer["ID"],
            "NAME" => $offer["NAME"] . ($parameters ? " · " . implode(" · ", $parameters) : ""),
            "URL" => lbtechSeriesUrl((int) $series["IBLOCK_SECTION_ID"], $series["NAME"]) . "#models",
            "IMAGE" => $picture($series["PREVIEW_PICTURE"]),
            "ALT" => $offer["NAME"],
            "STOCK" => $stock,
            "STOCK_KEY" => $stock === "На складе" ? "in" : "out",
            "DIRECTION" => $context["DIRECTION"],
            "DIRECTION_NAME" => $context["DIRECTION_NAME"],
            "DIAMETER" => $diameter,
            "OFFER_ID" => (int) $offer["ID"],
            "THORLABS" => $thorlabs,
            "PARAMETERS" => implode(" · ", $parameters),
        ];
        if ($query !== "" && $thorlabs !== "" && mb_stripos($thorlabs, $query) !== false) {
            $arResult["LBTEX"]["ANALOGS"][] = $product;
        }
    } else {
        $series = $getSeries((int) $itemId);
        if (!$series) {
            continue;
        }
        $context = $sectionContext($catalogId, (int) $series["IBLOCK_SECTION_ID"]);
        $stock = $availability((int) $series["ID"]);
        $product = [
            "ID" => (int) $series["ID"],
            "NAME" => $series["NAME"],
            "URL" => lbtechSeriesUrl((int) $series["IBLOCK_SECTION_ID"], $series["NAME"]),
            "IMAGE" => $picture($series["PREVIEW_PICTURE"]),
            "ALT" => $series["NAME"],
            "STOCK" => $stock,
            "STOCK_KEY" => $stock === "В наличии" ? "in" : "out",
            "DIRECTION" => $context["DIRECTION"],
            "DIRECTION_NAME" => $context["DIRECTION_NAME"],
            "DIAMETER" => "",
            "OFFER_ID" => 0,
            "THORLABS" => "",
            "PARAMETERS" => "",
        ];
    }
    $arResult["LBTEX"]["PRODUCTS"][] = $product;
    if ($product["DIRECTION"] !== "") {
        $arResult["LBTEX"]["DIRECTIONS"][$product["DIRECTION"]] = $product["DIRECTION_NAME"];
    }
    if ($product["DIAMETER"] !== "") {
        $arResult["LBTEX"]["DIAMETERS"][$product["DIAMETER"]] = $product["DIAMETER"];
    }
}

$arResult["LBTEX"]["ARTICLE_IDS"] = array_values(array_unique($arResult["LBTEX"]["ARTICLE_IDS"]));
$arResult["LBTEX"]["TOTAL"] = count($arResult["LBTEX"]["PRODUCTS"]) + count($arResult["LBTEX"]["SECTIONS"]) + count($arResult["LBTEX"]["ARTICLE_IDS"]);

if (defined("BX_COMP_MANAGED_CACHE")) {
    foreach (array_filter([$catalogId, $offersId, $publicationsId]) as $iblockId) {
        $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $iblockId);
    }
}
