<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

use Bitrix\Main\Loader;
use Bitrix\Sale\Basket;
use Bitrix\Sale\Fuser;

function basketExportFail(int $status, string $message): void
{
    http_response_code($status);
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode(["success" => false, "error" => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

function basketExportXml(string $value): string
{
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, "UTF-8");
}

function basketExportXlsx(array $rows): string
{
    $sheetRows = [
        ["Позиция", "Описание / артикул", "Количество"],
    ];
    foreach ($rows as $row) {
        $sheetRows[] = [$row["name"], $row["description"], (int) $row["quantity"]];
    }
    $cells = [];
    foreach ($sheetRows as $rowIndex => $row) {
        $number = $rowIndex + 1;
        $cells[] = '<row r="' . $number . '">';
        foreach ($row as $columnIndex => $value) {
            $reference = chr(65 + $columnIndex) . $number;
            if (is_int($value)) {
                $cells[] = '<c r="' . $reference . '" t="n"><v>' . $value . '</v></c>';
            } else {
                $cells[] = '<c r="' . $reference . '" t="inlineStr"><is><t>' . basketExportXml($value) . '</t></is></c>';
            }
        }
        $cells[] = "</row>";
    }
    $files = [
        "[Content_Types].xml" => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>',
        "_rels/.rels" => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
        "xl/workbook.xml" => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Спецификация" sheetId="1" r:id="rId1"/></sheets></workbook>',
        "xl/_rels/workbook.xml.rels" => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>',
        "xl/worksheets/sheet1.xml" => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><cols><col min="1" max="1" width="36" customWidth="1"/><col min="2" max="2" width="70" customWidth="1"/><col min="3" max="3" width="14" customWidth="1"/></cols><sheetData>' . implode("", $cells) . '</sheetData></worksheet>',
    ];
    $path = tempnam(sys_get_temp_dir(), "lbtech-xlsx-");
    $zip = new ZipArchive();
    if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException("Не удалось создать XLSX");
    }
    foreach ($files as $name => $contents) {
        $zip->addFromString($name, $contents);
    }
    $zip->close();
    $contents = file_get_contents($path);
    unlink($path);
    return $contents;
}

function basketExportWrap(string $text, string $font, int $size, int $maxWidth): array
{
    $lines = [];
    $line = "";
    foreach (preg_split('/\s+/u', trim($text)) ?: [] as $word) {
        $candidate = $line === "" ? $word : $line . " " . $word;
        $box = imagettfbbox($size, 0, $font, $candidate);
        if ($line !== "" && $box[2] > $maxWidth) {
            $lines[] = $line;
            $line = $word;
        } else {
            $line = $candidate;
        }
    }
    if ($line !== "") {
        $lines[] = $line;
    }
    return $lines;
}

function basketExportPdf(array $rows, string $title): string
{
    $font = $_SERVER["DOCUMENT_ROOT"] . "/bitrix/fonts/opensans-regular.ttf";
    $bold = $_SERVER["DOCUMENT_ROOT"] . "/bitrix/fonts/opensans-bold.ttf";
    if (!is_file($font) || !is_file($bold)) {
        throw new RuntimeException("Шрифт PDF недоступен");
    }
    $pages = [];
    $image = null;
    $y = 0;
    $pageNumber = 0;
    $startPage = static function () use (&$image, &$y, &$pageNumber, $font) {
        $image = imagecreatetruecolor(1240, 1754);
        $background = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $background);
        $y = 90;
        $pageNumber++;
    };
    $write = static function (string $text, int $size = 21, bool $isBold = false, int $gap = 14) use (&$image, &$y, $font, $bold) {
        $color = imagecolorallocate($image, 32, 39, 35);
        imagettftext($image, $size, 0, 70, $y, $color, $isBold ? $bold : $font, $text);
        $y += $size + $gap;
    };
    $finishPage = static function () use (&$image, &$pages, $font, &$pageNumber) {
        $color = imagecolorallocate($image, 100, 108, 102);
        imagettftext($image, 16, 0, 70, 1680, $color, $font, "ЛБТЭК · info@lbtek.shop · страница " . $pageNumber);
        ob_start();
        imagejpeg($image, null, 90);
        $pages[] = ["jpeg" => ob_get_clean(), "width" => 1240, "height" => 1754];
        imagedestroy($image);
    };
    $startPage();
    $write($title, 34, true, 24);
    $write("Дата: " . date("d.m.Y"), 19, false, 18);
    $write("Цена по запросу. Стоимость и срок подтвердит менеджер.", 20, false, 34);
    foreach ($rows as $index => $row) {
        $nameLines = basketExportWrap(($index + 1) . ". " . $row["name"], $bold, 24, 1100);
        $descriptionLines = $row["description"] !== "" ? basketExportWrap($row["description"], $font, 20, 1100) : [];
        $height = count($nameLines) * 38 + count($descriptionLines) * 32 + 88;
        if ($y + $height > 1610) {
            $finishPage();
            $startPage();
        }
        foreach ($nameLines as $line) {
            $write($line, 24, true, 12);
        }
        foreach ($descriptionLines as $line) {
            $write($line, 20, false, 10);
        }
        $write("Количество: " . (int) $row["quantity"], 20, false, 16);
        $lineColor = imagecolorallocate($image, 224, 229, 225);
        imageline($image, 70, $y, 1170, $y, $lineColor);
        $y += 30;
    }
    $finishPage();

    $objects = [
        1 => "<< /Type /Catalog /Pages 2 0 R >>",
    ];
    $kids = [];
    foreach ($pages as $index => $page) {
        $pageId = 3 + $index * 3;
        $imageId = $pageId + 1;
        $contentId = $pageId + 2;
        $kids[] = $pageId . " 0 R";
        $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595.28 841.89] /Resources << /XObject << /Im1 " . $imageId . " 0 R >> >> /Contents " . $contentId . " 0 R >>";
        $objects[$imageId] = ["binary" => $page["jpeg"], "dictionary" => "<< /Type /XObject /Subtype /Image /Width " . $page["width"] . " /Height " . $page["height"] . " /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length " . strlen($page["jpeg"]) . " >>"];
        $content = "q 595.28 0 0 841.89 0 0 cm /Im1 Do Q";
        $objects[$contentId] = "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "\nendstream";
    }
    $objects[2] = "<< /Type /Pages /Kids [" . implode(" ", $kids) . "] /Count " . count($pages) . " >>";
    ksort($objects);
    $pdf = "%PDF-1.4\n";
    $offsets = [0];
    foreach ($objects as $id => $object) {
        $offsets[$id] = strlen($pdf);
        if (is_array($object)) {
            $pdf .= $id . " 0 obj\n" . $object["dictionary"] . "\nstream\n" . $object["binary"] . "\nendstream\nendobj\n";
        } else {
            $pdf .= $id . " 0 obj\n" . $object . "\nendobj\n";
        }
    }
    $xref = strlen($pdf);
    $lastId = max(array_keys($objects));
    $pdf .= "xref\n0 " . ($lastId + 1) . "\n0000000000 65535 f \n";
    for ($id = 1; $id <= $lastId; $id++) {
        $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
    }
    $pdf .= "trailer\n<< /Size " . ($lastId + 1) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF\n";
    return $pdf;
}

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        basketExportFail(405, "Метод не поддерживается");
    }
    if (!check_bitrix_sessid()) {
        basketExportFail(403, "Сессия устарела. Обновите страницу.");
    }
    foreach (["sale", "iblock"] as $module) {
        if (!Loader::includeModule($module)) {
            basketExportFail(500, "Не удалось загрузить модуль " . $module);
        }
    }
    $format = (string) ($_POST["format"] ?? "");
    if (!in_array($format, ["xlsx", "pdf", "kp"], true)) {
        basketExportFail(400, "Неизвестный формат");
    }
    $selectedIds = array_values(array_filter(array_map("intval", (array) ($_POST["items"] ?? []))));
    if ($format !== "kp" && !$selectedIds) {
        basketExportFail(422, "Выберите позиции для выгрузки");
    }
    $basket = Basket::loadItemsForFUser(Fuser::getId(true), "s1");
    $rows = [];
    $offerIds = [];
    foreach ($basket->getBasketItems() as $item) {
        if ($format !== "kp" && !in_array((int) $item->getId(), $selectedIds, true)) {
            continue;
        }
        $customText = "";
        $components = "";
        foreach ($item->getPropertyCollection() as $property) {
            if ($property->getField("CODE") === "LBTEX_CUSTOM_TEXT") {
                $customText = (string) $property->getField("VALUE");
            }
            if ($property->getField("CODE") === "LBTEX_COMPONENTS") {
                $components = (string) $property->getField("VALUE");
            }
        }
        $productId = (int) $item->getProductId();
        if ($productId > 0 && !$components) {
            $offerIds[] = $productId;
        }
        $rows[] = [
            "itemId" => (int) $item->getId(),
            "productId" => $productId,
            "name" => (string) $item->getField("NAME"),
            "description" => $customText !== "" ? $customText : str_replace("\n", "; ", $components),
            "quantity" => (int) $item->getQuantity(),
        ];
    }
    if (!$rows) {
        basketExportFail(422, "В корзине нет выбранных позиций");
    }
    $offers = [];
    if ($offerIds) {
        $offerRows = CIBlockElement::GetList([], ["ID" => $offerIds, "IBLOCK_ID" => lbtechIblockId("catalog_offers")], false, false, ["ID"]);
        while ($offer = $offerRows->Fetch()) {
            $offers[(int) $offer["ID"]] = ["PROPERTIES" => []];
        }
        if ($offers) {
            CIBlockElement::GetPropertyValuesArray($offers, lbtechIblockId("catalog_offers"), ["ID" => array_keys($offers)]);
        }
    }
    foreach ($rows as &$row) {
        if ($row["description"] !== "") {
            continue;
        }
        $thorlabs = $offers[$row["productId"]]["PROPERTIES"]["THORLABS"]["VALUE"] ?? "";
        $row["description"] = $thorlabs ? "Thorlabs: " . $thorlabs : "Каталожная позиция";
    }
    unset($row);

    $date = date("Y-m-d");
    if ($format === "xlsx") {
        $contents = basketExportXlsx($rows);
        $filename = "specification-" . $date . ".xlsx";
        $contentType = "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet";
    } else {
        $contents = basketExportPdf($rows, $format === "kp" ? "Коммерческое предложение" : "Спецификация заявки");
        $filename = ($format === "kp" ? "offer-" : "specification-") . $date . ".pdf";
        $contentType = "application/pdf";
    }
    header("Content-Type: " . $contentType);
    header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
    header("Content-Length: " . strlen($contents));
    echo $contents;
} catch (Throwable $error) {
    AddMessage2Log("LBTEX export: " . $error->getMessage());
    basketExportFail(500, "Не удалось сформировать файл");
}
