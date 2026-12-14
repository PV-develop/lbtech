<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (in_array($_SERVER["HTTP_HOST"] ?? "", ["lbtech-test.site001.ru", "lbtech-test.site001.ru.swtest.ru"], true)) {
    AddEventHandler("main", "onBeforeUserLoginByHttpAuth", static function (&$arAuth): void {
        if (($arAuth["basic"]["username"] ?? "") === "staging") {
            unset($arAuth["basic"]);
        }
    });
}

if (!function_exists("lbtechIblockId")) {
    function lbtechIblockId(string $code): int
    {
        static $ids = [];
        if (!array_key_exists($code, $ids)) {
            Bitrix\Main\Loader::includeModule("iblock");
            $row = Bitrix\Iblock\IblockTable::getList([
                "select" => ["ID"],
                "filter" => ["IBLOCK_TYPE_ID" => "lbtech", "CODE" => $code, "ACTIVE" => "Y"],
            ])->fetch();
            $ids[$code] = $row ? (int) $row["ID"] : 0;
        }
        return $ids[$code];
    }
}


if (!function_exists("lbtechPlural")) {
    function lbtechPlural(int $number, string $one, string $few, string $many): string
    {
        $mod100 = abs($number) % 100;
        $mod10 = $mod100 % 10;
        if ($mod100 > 10 && $mod100 < 20) {
            return $many;
        }
        if ($mod10 > 1 && $mod10 < 5) {
            return $few;
        }
        return $mod10 === 1 ? $one : $many;
    }
}

if (!function_exists("lbtechCatalogStats")) {
    function lbtechCatalogStats(): array
    {
        static $stats;
        if ($stats !== null) {
            return $stats;
        }
        $stats = ["sections" => 0, "elements" => 0];
        $iblockId = lbtechIblockId("catalog");
        if ($iblockId > 0) {
            $stats["sections"] = Bitrix\Iblock\SectionTable::getCount(["IBLOCK_ID" => $iblockId, "ACTIVE" => "Y", "DEPTH_LEVEL" => 1]);
            $stats["elements"] = Bitrix\Iblock\ElementTable::getCount(["IBLOCK_ID" => $iblockId, "ACTIVE" => "Y"]);
        }
        return $stats;
    }
}

if (!function_exists("lbtechPrepareCatalogSections")) {
    function lbtechPrepareCatalogSections(array &$arResult): void
    {
        if (empty($arResult["SECTIONS"])) {
            $arResult["TOTAL_SECTIONS"] = 0;
            return;
        }
        Bitrix\Main\Loader::includeModule("iblock");
        foreach ($arResult["SECTIONS"] as &$section) {
            $section["REAL_COUNT"] = lbtechSectionElementCount((int) $section["ID"]);
            $homeImage = $section["UF_HOME_IMAGE"] ?? null;
            $pictureId = is_array($homeImage) ? (int) ($homeImage["ID"] ?? 0) : (int) $homeImage;
            if (!$pictureId) {
                $picture = $section["PICTURE"] ?? null;
                $pictureId = is_array($picture) ? (int) ($picture["ID"] ?? 0) : (int) $picture;
            }
            $section["HOME_PICTURE"] = null;
            if ($pictureId) {
                $resized = CFile::ResizeImageGet($pictureId, ["width" => 800, "height" => 600], BX_RESIZE_IMAGE_PROPORTIONAL, true);
                if ($resized) {
                    $section["HOME_PICTURE"] = [
                        "SRC" => $resized["src"],
                        "WIDTH" => $resized["width"],
                        "HEIGHT" => $resized["height"],
                        "ALT" => $section["NAME"],
                    ];
                }
            }
        }
        unset($section);
        usort($arResult["SECTIONS"], fn($a, $b) => [(int) ($a["UF_HOME_SORT"] ?? 0), (int) $a["ID"]] <=> [(int) ($b["UF_HOME_SORT"] ?? 0), (int) $b["ID"]]);
        $arResult["TOTAL_SECTIONS"] = count($arResult["SECTIONS"]);
    }
}


if (!function_exists("lbtechCurrentSectionId")) {
    function lbtechCurrentSectionId(array $arResult): int
    {
        $variables = $arResult["VARIABLES"] ?? [];
        $sectionId = (int) ($variables["SECTION_ID"] ?? 0);
        if ($sectionId > 0) {
            return $sectionId;
        }
        $code = $variables["SECTION_CODE"] ?? "";
        if ($code === "") {
            return 0;
        }
        $row = Bitrix\Iblock\SectionTable::getList([
            "select" => ["ID"],
            "filter" => ["IBLOCK_ID" => lbtechIblockId("catalog"), "CODE" => $code, "ACTIVE" => "Y"],
        ])->fetch();
        return $row ? (int) $row["ID"] : 0;
    }
}

if (!function_exists("lbtechSectionElementCount")) {
    function lbtechSectionElementCount(int $sectionId): int
    {
        static $counts = [];
        if ($sectionId <= 0) {
            return 0;
        }
        if (array_key_exists($sectionId, $counts)) {
            return $counts[$sectionId];
        }
        Bitrix\Main\Loader::includeModule("iblock");
        $result = CIBlockElement::GetList([], [
            "IBLOCK_ID" => lbtechIblockId("catalog"),
            "SECTION_ID" => $sectionId,
            "INCLUDE_SUBSECTIONS" => "Y",
            "ACTIVE" => "Y",
        ], false, false, ["ID"]);
        $counts[$sectionId] = (int) $result->SelectedRowsCount();
        return $counts[$sectionId];
    }
}

if (!function_exists("lbtechAddCatalogSectionChain")) {
    function lbtechAddCatalogSectionChain(int $sectionId): void
    {
        global $APPLICATION;
        $sections = [];
        $visited = [];
        while ($sectionId > 0 && !isset($visited[$sectionId])) {
            $visited[$sectionId] = true;
            $section = Bitrix\Iblock\SectionTable::getList([
                "select" => ["ID", "NAME", "CODE", "IBLOCK_SECTION_ID"],
                "filter" => ["ID" => $sectionId, "ACTIVE" => "Y"],
            ])->fetch();
            if (!$section) {
                break;
            }
            array_unshift($sections, $section);
            $sectionId = (int) $section["IBLOCK_SECTION_ID"];
        }
        $url = "/catalog/";
        foreach ($sections as $section) {
            $url .= $section["CODE"] . "/";
            $APPLICATION->AddChainItem($section["NAME"], $url);
        }
    }
}

if (!function_exists("lbtechSeriesUrl")) {
    function lbtechSeriesUrl(int $sectionId, string $seriesName): string
    {
        static $urls = [];
        $key = $sectionId . ":" . $seriesName;
        if (array_key_exists($key, $urls)) {
            return $urls[$key];
        }
        $urls[$key] = "";
        if ($sectionId <= 0 || $seriesName === "") {
            return "";
        }
        Bitrix\Main\Loader::includeModule("iblock");
        $series = CIBlockElement::GetList(["SORT" => "ASC"], [
            "IBLOCK_ID" => lbtechIblockId("catalog"),
            "SECTION_ID" => $sectionId,
            "NAME" => $seriesName,
            "ACTIVE" => "Y",
        ], false, ["nTopCount" => 1], ["ID", "CODE", "IBLOCK_ID", "IBLOCK_SECTION_ID"])->Fetch();
        if (!$series) {
            return "";
        }
        $codes = [];
        $chain = CIBlockSection::GetNavChain($series["IBLOCK_ID"], $series["IBLOCK_SECTION_ID"]);
        while ($section = $chain->Fetch()) {
            $codes[] = $section["CODE"];
        }
        $codes[] = $series["CODE"];
        $urls[$key] = "/catalog/" . implode("/", $codes) . "/";
        return $urls[$key];
    }
}

if (!function_exists("lbtechSectionModelGroups")) {
    function lbtechSectionModelGroups(int $sectionId): array
    {
        if ($sectionId <= 0) {
            return [];
        }
        Bitrix\Main\Loader::includeModule("iblock");
        $groups = [];
        $seriesItems = CIBlockElement::GetList(["SORT" => "ASC", "NAME" => "ASC"], [
            "IBLOCK_ID" => lbtechIblockId("catalog"),
            "SECTION_ID" => $sectionId,
            "ACTIVE" => "Y",
        ], false, false, ["ID", "NAME", "CODE", "IBLOCK_ID"]);
        $propertyValue = static function (array $property, string $fallback = ""): string {
            $value = $property["VALUE_ENUM"] ?? $property["VALUE"] ?? $fallback;
            if (is_array($value)) {
                $value = reset($value);
            }
            return is_scalar($value) ? (string) $value : $fallback;
        };
        while ($series = $seriesItems->Fetch()) {
            $models = [];
            $offers = CIBlockElement::GetList(["SORT" => "ASC", "NAME" => "ASC"], [
                "IBLOCK_ID" => lbtechIblockId("catalog_offers"),
                "PROPERTY_CML2_LINK" => $series["ID"],
                "ACTIVE" => "Y",
            ], false, false, ["ID", "IBLOCK_ID", "NAME"]);
            while ($offer = $offers->Fetch()) {
                $properties = [];
                $propertyRows = CIBlockElement::GetProperty($offer["IBLOCK_ID"], $offer["ID"]);
                while ($property = $propertyRows->Fetch()) {
                    $properties[$property["CODE"]] = $property;
                }
                $material = $propertyValue($properties["MATERIAL"] ?? []);
                $models[] = [
                    "ID" => (int) $offer["ID"],
                    "ARTICLE" => $offer["NAME"],
                    "DIAMETER" => $propertyValue($properties["DIAMETER"] ?? []),
                    "FOCAL" => $propertyValue($properties["FOCAL"] ?? []),
                    "MATERIAL" => $material,
                    "MATERIAL_KEY" => ["N-BK7" => "bk7", "Кварц" => "quartz", "CaF₂" => "caf2"][$material] ?? "",
                    "WAVE_MIN" => $propertyValue($properties["WAVE_MIN"] ?? []),
                    "WAVE_MAX" => $propertyValue($properties["WAVE_MAX"] ?? []),
                    "THORLABS" => $propertyValue($properties["THORLABS"] ?? [], "—"),
                    "STOCK_TEXT" => $propertyValue($properties["STOCK_TEXT"] ?? [], "Под заказ"),
                ];
            }
            if ($models) {
                $groups[] = [
                    "ID" => (int) $series["ID"],
                    "NAME" => $series["NAME"],
                    "URL" => lbtechSeriesUrl($sectionId, $series["NAME"]),
                    "MODELS" => $models,
                ];
            }
        }
        return $groups;
    }
}

if (!function_exists("lbtechCurrentElement")) {
    function lbtechCurrentElement(array $arResult): ?array
    {
        $variables = $arResult["VARIABLES"] ?? [];
        $filter = ["IBLOCK_ID" => lbtechIblockId("catalog"), "ACTIVE" => "Y"];
        if ((int) ($variables["ELEMENT_ID"] ?? 0) > 0) {
            $filter["ID"] = (int) $variables["ELEMENT_ID"];
        } elseif (!empty($variables["ELEMENT_CODE"])) {
            $filter["CODE"] = $variables["ELEMENT_CODE"];
        } else {
            return null;
        }
        $item = Bitrix\Iblock\ElementTable::getList([
            "select" => ["ID", "NAME", "CODE", "IBLOCK_SECTION_ID"],
            "filter" => $filter,
        ])->fetch();
        return $item ?: null;
    }
}
