<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$component = $this->getComponent();
$arParams = $component->applyTemplateModifications();

$elements = [$arResult["ID"] => $arResult];
CIBlockElement::GetPropertyValuesArray($elements, $arResult["IBLOCK_ID"], ["ID" => $arResult["ID"]]);
$arResult["PROPERTIES"] = $elements[$arResult["ID"]]["PROPERTIES"] ?? [];

$arResult["GALLERY"] = [];
$galleryProperty = $arResult["PROPERTIES"]["GALLERY"] ?? [];
$galleryIds = $galleryProperty["VALUE"] ?? [];
if (!is_array($galleryIds)) {
    $galleryIds = [$galleryIds];
}
$descriptions = $galleryProperty["DESCRIPTION"] ?? [];
foreach ($galleryIds as $index => $fileId) {
    if (!(int) $fileId) {
        continue;
    }
    $resized = CFile::ResizeImageGet((int) $fileId, ["width" => 1200, "height" => 900], BX_RESIZE_IMAGE_PROPORTIONAL, true);
    if ($resized) {
        $arResult["GALLERY"][] = [
            "SRC" => $resized["src"],
            "WIDTH" => $resized["width"],
            "HEIGHT" => $resized["height"],
            "ALT" => is_array($descriptions) ? ($descriptions[$index] ?? $arResult["NAME"]) : $arResult["NAME"],
        ];
    }
}
if (!$arResult["GALLERY"] && !empty($arResult["PREVIEW_PICTURE"]["SRC"])) {
    $arResult["GALLERY"][] = [
        "SRC" => $arResult["PREVIEW_PICTURE"]["SRC"],
        "WIDTH" => $arResult["PREVIEW_PICTURE"]["WIDTH"] ?? 960,
        "HEIGHT" => $arResult["PREVIEW_PICTURE"]["HEIGHT"] ?? 640,
        "ALT" => $arResult["PREVIEW_PICTURE"]["ALT"] ?? $arResult["NAME"],
    ];
}

$arResult["DOCUMENTS"] = [];
$documentIds = [];
$documentDescriptions = [];
$documentRows = CIBlockElement::GetProperty($arResult["IBLOCK_ID"], $arResult["ID"], "SORT", "ASC", ["CODE" => "DOCUMENTS"]);
while ($document = $documentRows->Fetch()) {
    if ($document["VALUE"] !== null) {
        $documentIds[] = $document["VALUE"];
        $documentDescriptions[] = $document["DESCRIPTION"] ?? "";
    }
}
$documentNames = [];
$documentNameRows = CIBlockElement::GetProperty($arResult["IBLOCK_ID"], $arResult["ID"], "SORT", "ASC", ["CODE" => "DOCUMENT_NAMES"]);
while ($documentName = $documentNameRows->Fetch()) {
    if ($documentName["VALUE"] !== null) {
        $documentNames[] = $documentName["VALUE"];
    }
}
foreach ($documentIds as $index => $fileId) {
    if (!(int) $fileId) {
        continue;
    }
    $file = CFile::GetFileArray((int) $fileId);
    if (!$file) {
        continue;
    }
    $description = is_array($documentDescriptions) ? ($documentDescriptions[$index] ?? "") : $documentDescriptions;
    $documentName = trim((string) ($documentNames[$index] ?? ""));
    if ($documentName === "") {
        $documentName = $description;
    }
    $extension = strtoupper(pathinfo($file["ORIGINAL_NAME"] ?: $file["FILE_NAME"], PATHINFO_EXTENSION));
    $arResult["DOCUMENTS"][] = [
        "NAME" => $documentName !== "" ? $documentName : pathinfo($file["ORIGINAL_NAME"], PATHINFO_FILENAME),
        "URL" => $file["SRC"],
        "EXTENSION" => $extension,
        "CLASS" => strtolower(preg_replace("/[^a-z0-9]+/i", "", $extension)),
        "SIZE" => CFile::FormatSize((int) $file["FILE_SIZE"]),
    ];
}

$offers = $arResult["OFFERS"] ?? [];
if (!$offers) {
    $offers = [];
    $offerItems = CIBlockElement::GetList(["SORT" => "ASC"], [
        "IBLOCK_ID" => lbtechIblockId("catalog_offers"),
        "PROPERTY_CML2_LINK" => $arResult["ID"],
        "ACTIVE" => "Y",
    ], false, false, ["ID", "IBLOCK_ID", "NAME"]);
    while ($offer = $offerItems->Fetch()) {
        $offers[] = $offer;
    }
}
if ($offers) {
    $offerElements = [];
    foreach ($offers as $offer) {
        $offerElements[$offer["ID"]] = $offer;
    }
    foreach ($offerElements as $offerId => &$offer) {
        $offer["PROPERTIES"] = [];
        $propertyRows = CIBlockElement::GetProperty($offer["IBLOCK_ID"], $offerId);
        while ($property = $propertyRows->Fetch()) {
            $offer["PROPERTIES"][$property["CODE"]] = $property;
        }
    }
    unset($offer);
    $offers = $offerElements;
}

$propertyValue = static function (array $property, string $fallback = ""): string {
    $value = $property["VALUE_ENUM"] ?? $property["VALUE"] ?? $fallback;
    if (is_array($value)) {
        $value = reset($value);
    }
    return is_scalar($value) ? (string) $value : $fallback;
};

$arResult["MODELS"] = [];
foreach ($offers as $offer) {
    $properties = $offer["PROPERTIES"] ?? [];
    $stockText = $propertyValue($properties["STOCK_TEXT"] ?? []);
    if ($stockText === "") {
        $stockText = (float) ($offer["PRODUCT"]["QUANTITY"] ?? 0) > 0 ? "На складе" : "Под заказ";
    }
    $arResult["MODELS"][] = [
        "ID" => (int) $offer["ID"],
        "ARTICLE" => $offer["NAME"],
        "SEAT" => $propertyValue($properties["SEAT"] ?? []),
        "STANDARD" => $propertyValue($properties["STANDARD"] ?? []),
        "DIAMETER" => $propertyValue($properties["DIAMETER"] ?? []),
        "FOCAL" => $propertyValue($properties["FOCAL"] ?? []),
        "MATERIAL" => $propertyValue($properties["MATERIAL"] ?? []),
        "WAVE_MIN" => $propertyValue($properties["WAVE_MIN"] ?? []),
        "WAVE_MAX" => $propertyValue($properties["WAVE_MAX"] ?? []),
        "THORLABS" => $propertyValue($properties["THORLABS"] ?? [], "—"),
        "STOCK_TEXT" => $stockText,
    ];
}
usort($arResult["MODELS"], fn($a, $b) => strnatcasecmp($a["ARTICLE"], $b["ARTICLE"]));
$arResult["MODEL_COUNT"] = count($arResult["MODELS"]);
$arResult["MODEL_VIEW"] = "standard";
foreach ($arResult["MODELS"] as $model) {
    if ($model["DIAMETER"] !== "" || $model["FOCAL"] !== "") {
        $arResult["MODEL_VIEW"] = "lens";
        break;
    }
}

$arResult["SPECS"] = [];
$specRows = CIBlockElement::GetProperty($arResult["IBLOCK_ID"], $arResult["ID"], "SORT", "ASC", ["CODE" => "SPECS"]);
while ($spec = $specRows->Fetch()) {
    $name = trim((string) ($spec["DESCRIPTION"] ?? ""));
    $value = trim((string) ($spec["VALUE"] ?? ""));
    if ($name !== "" && $value !== "") {
        $arResult["SPECS"][] = ["NAME" => $name, "VALUE" => $value];
    }
}
if ($arResult["MODEL_VIEW"] === "lens") {
    $modelValues = static function (string $code) use ($arResult): array {
        $values = [];
        foreach ($arResult["MODELS"] as $model) {
            $value = trim((string) ($model[$code] ?? ""));
            if ($value !== "") {
                $values[$value] = $value;
            }
        }
        return array_values($values);
    };
    $diameters = $modelValues("DIAMETER");
    $focalLengths = $modelValues("FOCAL");
    $materials = $modelValues("MATERIAL");
    $coatings = [];
    foreach ($arResult["MODELS"] as $model) {
        if ($model["WAVE_MIN"] !== "" && $model["WAVE_MAX"] !== "") {
            $range = $model["WAVE_MIN"] . "–" . $model["WAVE_MAX"] . " нм";
            $coatings[$range] = $range;
        }
    }
    if ($diameters) {
        $arResult["SPECS"][] = ["NAME" => "Диаметры моделей", "VALUE" => implode(" / ", $diameters) . " мм"];
    }
    if ($focalLengths) {
        $arResult["SPECS"][] = ["NAME" => "Фокусные расстояния", "VALUE" => implode(" / ", $focalLengths) . " мм"];
    }
    if ($materials) {
        $arResult["SPECS"][] = ["NAME" => "Материалы", "VALUE" => implode(" / ", $materials)];
    }
    if ($coatings) {
        $arResult["SPECS"][] = ["NAME" => "Диапазоны покрытия", "VALUE" => implode(" / ", $coatings)];
    }
}
$arResult["SPECS"][] = ["NAME" => "Количество моделей", "VALUE" => (string) $arResult["MODEL_COUNT"]];
$brand = trim($propertyValue($arResult["PROPERTIES"]["BRAND"] ?? []));
if ($brand !== "") {
    $arResult["SPECS"][] = ["NAME" => "Бренд", "VALUE" => $brand];
}

$arResult["ANALOGS"] = [];
$analogLinks = [];
$analogRows = CIBlockElement::GetProperty($arResult["IBLOCK_ID"], $arResult["ID"], "SORT", "ASC", ["CODE" => "ANALOG_SERIES"]);
while ($analog = $analogRows->Fetch()) {
    $analogId = (int) $analog["VALUE"];
    if ($analogId > 0) {
        $analogLinks[$analogId] = trim((string) ($analog["DESCRIPTION"] ?? ""));
    }
}
if ($analogLinks) {
    $analogOfferIblockId = lbtechIblockId("catalog_offers");
    $addUniqueValue = static function (array &$values, string $value): void {
        $value = trim($value);
        if ($value !== "") {
            $values[$value] = $value;
        }
    };
    foreach ($analogLinks as $analogId => $difference) {
        $analog = CIBlockElement::GetList([], [
            "IBLOCK_ID" => $arResult["IBLOCK_ID"],
            "ID" => $analogId,
            "ACTIVE" => "Y",
        ], false, ["nTopCount" => 1], ["ID", "NAME", "IBLOCK_SECTION_ID"])->Fetch();
        if (!$analog) {
            continue;
        }
        $url = lbtechSeriesUrl((int) $analog["IBLOCK_SECTION_ID"], $analog["NAME"]);
        if ($url === "") {
            continue;
        }
        $availabilityRow = CIBlockElement::GetProperty($arResult["IBLOCK_ID"], $analogId, "SORT", "ASC", ["CODE" => "AVAILABILITY"])->Fetch();
        $availability = $propertyValue($availabilityRow ?: []);
        $fallbackSpecs = [];
        $specRows = CIBlockElement::GetProperty($arResult["IBLOCK_ID"], $analogId, "SORT", "ASC", ["CODE" => "SPECS"]);
        while ($spec = $specRows->Fetch()) {
            $addUniqueValue($fallbackSpecs, (string) ($spec["VALUE"] ?? ""));
        }
        $offerIds = [];
        $diameters = $focalLengths = $seats = $standards = [];
        $analogOffers = CIBlockElement::GetList(["ID" => "ASC"], [
            "IBLOCK_ID" => $analogOfferIblockId,
            "PROPERTY_CML2_LINK" => $analogId,
            "ACTIVE" => "Y",
        ], false, false, ["ID", "IBLOCK_ID"]);
        while ($offer = $analogOffers->Fetch()) {
            $offerIds[] = (int) $offer["ID"];
            $offerProperties = [];
            $propertyRows = CIBlockElement::GetProperty($offer["IBLOCK_ID"], $offer["ID"]);
            while ($property = $propertyRows->Fetch()) {
                $offerProperties[$property["CODE"]] = $property;
            }
            $addUniqueValue($diameters, $propertyValue($offerProperties["DIAMETER"] ?? []));
            $addUniqueValue($focalLengths, $propertyValue($offerProperties["FOCAL"] ?? []));
            $addUniqueValue($seats, $propertyValue($offerProperties["SEAT"] ?? []));
            $addUniqueValue($standards, $propertyValue($offerProperties["STANDARD"] ?? []));
        }
        $parameters = [];
        if ($diameters) {
            $parameters[] = "Ø " . implode(" / ", $diameters) . " мм";
        }
        if ($focalLengths) {
            $parameters[] = "f " . implode(" / ", $focalLengths) . " мм";
        }
        if (!$diameters && !$focalLengths) {
            if ($seats) {
                $parameters[] = implode(" / ", $seats);
            }
            if ($standards) {
                $parameters[] = implode(" / ", $standards);
            }
            if (!$parameters) {
                $parameters = array_slice($fallbackSpecs, 0, 2);
            }
        }
        $offerCount = count($offerIds);
        $arResult["ANALOGS"][] = [
            "ID" => $analogId,
            "NAME" => $analog["NAME"],
            "URL" => $url,
            "PARAMETERS" => implode(" · ", $parameters),
            "DIFFERENCE" => $difference,
            "AVAILABILITY" => $availability,
            "OFFER_ID" => $offerCount === 1 ? $offerIds[0] : 0,
            "ACTION_URL" => $url . ($offerCount > 0 ? "#models" : ""),
            "ACTION_TEXT" => $offerCount > 1 ? "Выбрать модель" : "Открыть серию",
        ];
    }
    if (defined("BX_COMP_MANAGED_CACHE") && $analogOfferIblockId > 0) {
        $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $analogOfferIblockId);
    }
}

$arResult["KIT"] = null;
$kitsId = lbtechIblockId("catalog_kits");
if ($kitsId > 0) {
    $kit = CIBlockElement::GetList(["ID" => "ASC"], [
        "IBLOCK_ID" => $kitsId,
        "PROPERTY_SERIES" => $arResult["ID"],
        "ACTIVE" => "Y",
    ], false, ["nTopCount" => 1], ["ID", "NAME", "PREVIEW_PICTURE"])->Fetch();
    if ($kit) {
        $components = ["COMPONENT_NAME" => [], "COMPONENT_META" => [], "COMPONENT_QUANTITY" => []];
        $propertyRows = CIBlockElement::GetProperty($kitsId, $kit["ID"]);
        while ($property = $propertyRows->Fetch()) {
            if (isset($components[$property["CODE"]])) {
                $components[$property["CODE"]][] = $property["VALUE"];
            }
        }
        $kitComponents = [];
        foreach ($components["COMPONENT_NAME"] as $index => $name) {
            $kitComponents[] = [
                "NAME" => $name,
                "META" => $components["COMPONENT_META"][$index] ?? "",
                "QUANTITY" => $components["COMPONENT_QUANTITY"][$index] ?? "",
            ];
        }
        $image = CFile::ResizeImageGet($kit["PREVIEW_PICTURE"], ["width" => 1200, "height" => 900], BX_RESIZE_IMAGE_PROPORTIONAL, true);
        $arResult["KIT"] = [
            "ID" => (int) $kit["ID"],
            "NAME" => $kit["NAME"],
            "IMAGE" => $image ? $image["src"] : "",
            "COMPONENTS" => $kitComponents,
        ];
        if (defined("BX_COMP_MANAGED_CACHE")) {
            $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $kitsId);
        }
    }
}

$arResult["PUBLICATIONS_IBLOCK_ID"] = lbtechIblockId("publications");
$arResult["HAS_RELATED_ARTICLES"] = false;
if ($arResult["PUBLICATIONS_IBLOCK_ID"] > 0) {
    $relatedArticle = CIBlockElement::GetList([], [
        "IBLOCK_ID" => $arResult["PUBLICATIONS_IBLOCK_ID"],
        "ACTIVE" => "Y",
        "PROPERTY_RELATED_SERIES" => $arResult["ID"],
    ], false, ["nTopCount" => 1], ["ID"])->Fetch();
    $arResult["HAS_RELATED_ARTICLES"] = (bool) $relatedArticle;
    if (defined("BX_COMP_MANAGED_CACHE")) {
        $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $arResult["PUBLICATIONS_IBLOCK_ID"]);
    }
}

$arResult["FAQ_IBLOCK_ID"] = lbtechIblockId("faq");
$arResult["HAS_SERIES_FAQ"] = false;
if ($arResult["FAQ_IBLOCK_ID"] > 0) {
    $seriesQuestion = CIBlockElement::GetList([], [
        "IBLOCK_ID" => $arResult["FAQ_IBLOCK_ID"],
        "ACTIVE" => "Y",
        "PROPERTY_RELATED_SERIES" => $arResult["ID"],
    ], false, ["nTopCount" => 1], ["ID"])->Fetch();
    $arResult["HAS_SERIES_FAQ"] = (bool) $seriesQuestion;
    if (defined("BX_COMP_MANAGED_CACHE")) {
        $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $arResult["FAQ_IBLOCK_ID"]);
    }
}

if (defined("BX_COMP_MANAGED_CACHE")) {
    $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $arResult["IBLOCK_ID"]);
    if ($offers) {
        $firstOffer = $offers[array_key_first($offers)];
        $GLOBALS["CACHE_MANAGER"]->registerTag("iblock_id_" . $firstOffer["IBLOCK_ID"]);
    }
}
