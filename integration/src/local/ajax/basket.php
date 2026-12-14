<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

use Bitrix\Main\Loader;
use Bitrix\Sale\Basket;
use Bitrix\Sale\Fuser;

header("Content-Type: application/json; charset=UTF-8");

function basketFailure(int $status, string $message): void
{
    http_response_code($status);
    $response = Bitrix\Main\Context::getCurrent()->getResponse();
    $response->setContent(json_encode(["success" => false, "error" => $message], JSON_UNESCAPED_UNICODE));
    $response->send();
    exit;
}

function basketQuantity(Basket $basket): int
{
    $quantity = 0;
    foreach ($basket->getBasketItems() as $item) {
        $quantity += (int) $item->getQuantity();
    }
    return $quantity;
}

function basketItems(Basket $basket): array
{
    $items = [];
    foreach ($basket->getBasketItems() as $item) {
        $items[(int) $item->getProductId()] = (int) $item->getQuantity();
    }
    return $items;
}

function basketItemIds(Basket $basket): array
{
    $ids = [];
    foreach ($basket->getBasketItems() as $item) {
        $ids[] = ["id" => (int) $item->getId(), "productId" => (int) $item->getProductId(), "name" => (string) $item->getField("NAME")];
    }
    return $ids;
}

function basketCommandText(string $command): string
{
    $output = [];
    exec($command, $output, $status);
    return $status === 0 ? mb_substr(implode("\n", $output), 0, 500000) : "";
}

function basketXlsxText(string $path): string
{
    $zip = new ZipArchive();
    if ($zip->open($path) !== true) {
        return "";
    }
    $readXml = static function (string $name) use ($zip): ?SimpleXMLElement {
        $stat = $zip->statName($name);
        if (!$stat || (int) $stat["size"] > 5 * 1024 * 1024) {
            return null;
        }
        $contents = $zip->getFromName($name);
        return $contents === false ? null : simplexml_load_string($contents, "SimpleXMLElement", LIBXML_NONET);
    };
    $shared = [];
    $sharedXml = $readXml("xl/sharedStrings.xml");
    if ($sharedXml) {
        $sharedXml->registerXPathNamespace("main", "http://schemas.openxmlformats.org/spreadsheetml/2006/main");
        foreach ($sharedXml->xpath("//main:si") ?: [] as $item) {
            $item->registerXPathNamespace("main", "http://schemas.openxmlformats.org/spreadsheetml/2006/main");
            $value = "";
            foreach ($item->xpath(".//main:t") ?: [] as $part) {
                $value .= (string) $part;
            }
            $shared[] = $value;
        }
    }
    $texts = $shared;
    for ($index = 0; $index < $zip->numFiles; $index++) {
        $name = $zip->getNameIndex($index);
        if (!preg_match("#^xl/worksheets/[^/]+\.xml$#", (string) $name)) {
            continue;
        }
        $sheet = $readXml($name);
        if (!$sheet) {
            continue;
        }
        $sheet->registerXPathNamespace("main", "http://schemas.openxmlformats.org/spreadsheetml/2006/main");
        foreach ($sheet->xpath("//main:c") ?: [] as $cell) {
            $cell->registerXPathNamespace("main", "http://schemas.openxmlformats.org/spreadsheetml/2006/main");
            $type = (string) $cell["t"];
            if ($type === "s") {
                $value = $cell->xpath("./main:v") ?: [];
                $sharedIndex = (int) ($value[0] ?? -1);
                if (isset($shared[$sharedIndex])) {
                    $texts[] = $shared[$sharedIndex];
                }
                continue;
            }
            $nodes = $cell->xpath($type === "inlineStr" ? ".//main:t" : "./main:v") ?: [];
            foreach ($nodes as $node) {
                $texts[] = (string) $node;
            }
        }
    }
    $zip->close();
    return mb_substr(implode("\n", $texts), 0, 500000);
}

function basketFileText(): string
{
    if (!isset($_FILES["spec_file"]) || $_FILES["spec_file"]["error"] === UPLOAD_ERR_NO_FILE) {
        return "";
    }
    $file = $_FILES["spec_file"];
    if ($file["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($file["tmp_name"])) {
        basketFailure(422, "Не удалось загрузить файл");
    }
    if ((int) $file["size"] > 10 * 1024 * 1024) {
        basketFailure(422, "Размер файла не должен превышать 10 МБ");
    }
    $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if (!in_array($extension, ["xls", "xlsx", "pdf"], true)) {
        basketFailure(422, "Допустимы только файлы .xls, .xlsx и .pdf");
    }
    $handle = fopen($file["tmp_name"], "rb");
    $signature = $handle ? fread($handle, 4) : "";
    if ($handle) {
        fclose($handle);
    }
    $validSignature = match ($extension) {
        "pdf" => $signature === "%PDF",
        "xls" => bin2hex($signature) === "d0cf11e0",
        "xlsx" => substr($signature, 0, 2) === "PK",
        default => false,
    };
    if (!$validSignature) {
        basketFailure(422, "Содержимое файла не соответствует его формату");
    }
    $path = $file["tmp_name"];
    return match ($extension) {
        "xlsx" => basketXlsxText($path),
        "xls" => basketCommandText("timeout 15 xls2csv " . escapeshellarg($path) . " 2>/dev/null"),
        "pdf" => basketCommandText("timeout 15 pdftotext -layout " . escapeshellarg($path) . " - 2>/dev/null"),
        default => "",
    };
}

function basketArticleCodes(string $text): array
{
    $codes = [];
    foreach (preg_split('/[\s,;]+/u', mb_strtoupper($text)) ?: [] as $code) {
        $code = trim($code, "\"'()[]{}.:");
        if (mb_strlen($code) < 2 || mb_strlen($code) > 100 || !preg_match("/[A-Z]/", $code) || !preg_match("/\d/", $code)) {
            continue;
        }
        $codes[$code] = true;
        if (count($codes) >= 200) {
            break;
        }
    }
    return array_keys($codes);
}

function basketFindOffers(array $codes): array
{
    $offers = [];
    if (!$codes) {
        return $offers;
    }
    $rows = CIBlockElement::GetList(["ID" => "ASC"], [
        "IBLOCK_ID" => lbtechIblockId("catalog_offers"),
        "ACTIVE" => "Y",
        ["LOGIC" => "OR", ["NAME" => $codes], ["PROPERTY_THORLABS" => $codes]],
    ], false, false, ["ID", "NAME", "PROPERTY_THORLABS"]);
    while ($row = $rows->Fetch()) {
        $product = ["ID" => (int) $row["ID"], "NAME" => $row["NAME"]];
        $offers[mb_strtoupper($row["NAME"])] = $product;
        $thorlabs = trim((string) ($row["PROPERTY_THORLABS_VALUE"] ?? ""));
        if ($thorlabs !== "") {
            $offers[mb_strtoupper($thorlabs)] = $product;
        }
    }
    return $offers;
}

function basketAddOffer(Basket $basket, array $product): void
{
    $item = null;
    foreach ($basket->getBasketItems() as $basketItem) {
        if ((int) $basketItem->getProductId() === $product["ID"]) {
            $item = $basketItem;
            break;
        }
    }
    $quantity = $item ? min(99, (int) $item->getQuantity() + 1) : 1;
    if (!$item) {
        $item = $basket->createItem("catalog", $product["ID"]);
        $item->setFields([
            "LID" => "s1",
            "CURRENCY" => Bitrix\Currency\CurrencyManager::getBaseCurrency(),
            "PRODUCT_PROVIDER_CLASS" => Bitrix\Catalog\Product\Basket::class,
        ]);
    }
    $item->setField("NAME", $product["NAME"]);
    $item->setField("QUANTITY", $quantity);
}

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        basketFailure(405, "Метод не поддерживается");
    }
    if (!check_bitrix_sessid()) {
        basketFailure(403, "Сессия устарела. Обновите страницу.");
    }
    foreach (["sale", "catalog", "iblock", "currency"] as $module) {
        if (!Loader::includeModule($module)) {
            basketFailure(500, "Не удалось загрузить модуль " . $module);
        }
    }

    $action = (string) ($_POST["action"] ?? "");
    if (!in_array($action, ["read", "add", "set", "remove", "import", "add_custom"], true)) {
        basketFailure(400, "Неизвестное действие");
    }

    $productId = (int) ($_POST["productId"] ?? 0);
    $kitsIblockId = lbtechIblockId("catalog_kits");
    $productIblockIds = array_filter([lbtechIblockId("catalog_offers"), $kitsIblockId]);
    if (!in_array($action, ["read", "import", "add_custom"], true)) {
        $product = Bitrix\Iblock\ElementTable::getList([
            "select" => ["ID", "IBLOCK_ID", "NAME"],
            "filter" => ["ID" => $productId, "IBLOCK_ID" => $productIblockIds, "ACTIVE" => "Y"],
        ])->fetch();
        if (!$product) {
            basketFailure(404, "Модель или комплект не найдены");
        }
    }

    $quantity = (int) ($_POST["quantity"] ?? 1);
    $quantity = min(99, max(1, $quantity));
    $fuserId = Fuser::getId(true);
    if ($fuserId === null) {
        $created = Fuser::add(["save" => true]);
        if (!$created->isSuccess()) {
            basketFailure(500, "Не удалось создать пользователя корзины");
        }
        $fuserId = (int) $created->getId();
    }
    $fuser = Bitrix\Sale\Internals\FuserTable::getRow([
        "select" => ["CODE"],
        "filter" => ["ID" => $fuserId],
    ]);
    $cookieValue = Bitrix\Main\Config\Option::get("sale", "encode_fuser_id") === "Y" ? (string) ($fuser["CODE"] ?? "") : (string) $fuserId;
    if ($cookieValue === "") {
        basketFailure(500, "Не удалось получить код пользователя корзины");
    }
    setcookie("BITRIX_SM_SALE_UID", $cookieValue, [
        "expires" => time() + 31104000,
        "path" => "/",
        "secure" => Bitrix\Main\Context::getCurrent()->getRequest()->isHttps(),
        "httponly" => false,
        "samesite" => "Lax",
    ]);
    $basket = Basket::loadItemsForFUser($fuserId, "s1");
    $item = null;
    if ($productId > 0) {
        foreach ($basket->getBasketItems() as $basketItem) {
            if ((int) $basketItem->getProductId() === $productId) {
                $item = $basketItem;
                break;
            }
        }
    }
    $productQuantity = $item ? (int) $item->getQuantity() : 0;
    $importAdded = 0;
    $notFound = [];

    if ($action === "import") {
        $text = trim((string) ($_POST["articles"] ?? "")) . "\n" . basketFileText();
        $codes = basketArticleCodes($text);
        if (!$codes) {
            basketFailure(422, "Введите артикулы или загрузите файл с артикулами");
        }
        $offers = basketFindOffers($codes);
        $addedProducts = [];
        foreach ($codes as $code) {
            if (!isset($offers[$code])) {
                $notFound[] = $code;
                continue;
            }
            if (isset($addedProducts[$offers[$code]["ID"]])) {
                continue;
            }
            $addedProducts[$offers[$code]["ID"]] = true;
            basketAddOffer($basket, $offers[$code]);
            $importAdded++;
        }
        if (!$importAdded) {
            basketFailure(422, "Модели не найдены: " . implode(", ", array_slice($notFound, 0, 20)));
        }
    } elseif ($action === "add_custom") {
        $customText = trim((string) ($_POST["customText"] ?? ""));
        if (mb_strlen($customText) < 3 || mb_strlen($customText) > 5000) {
            basketFailure(422, "Опишите позицию для инженера");
        }
        $item = $basket->createItem("catalog", 0);
        $item->setFields([
            "LID" => "s1",
            "CURRENCY" => Bitrix\Currency\CurrencyManager::getBaseCurrency(),
            "NAME" => "Позиция для инженера",
            "QUANTITY" => 1,
            "CUSTOM_PRICE" => "Y",
            "PRICE" => 0,
            "BASE_PRICE" => 0,
        ]);
        $item->getPropertyCollection()->setProperty([[
            "NAME" => "Описание позиции",
            "CODE" => "LBTEX_CUSTOM_TEXT",
            "VALUE" => $customText,
            "SORT" => 100,
        ]]);
        $productQuantity = 1;
    } elseif ($action === "add") {
        $productQuantity = min(99, $productQuantity + $quantity);
    } elseif ($action === "set") {
        $productQuantity = $quantity;
    } elseif ($action === "remove") {
        $productQuantity = 0;
    }

    if ($action === "remove" && $item) {
        $item->delete();
    } elseif (in_array($action, ["add", "set"], true)) {
        if (!$item) {
            $item = $basket->createItem("catalog", $productId);
            $item->setFields([
                "LID" => "s1",
                "CURRENCY" => Bitrix\Currency\CurrencyManager::getBaseCurrency(),
                "PRODUCT_PROVIDER_CLASS" => Bitrix\Catalog\Product\Basket::class,
            ]);
        }
        if ((int) $product["IBLOCK_ID"] === $kitsIblockId) {
            $components = [];
            if (!empty($_POST["components"])) {
                $decoded = json_decode((string) $_POST["components"], true);
                if (!is_array($decoded)) {
                    basketFailure(422, "Некорректный состав комплекта");
                }
                $components = array_values(array_filter(array_map(static fn($value) => is_scalar($value) ? trim((string) $value) : "", $decoded)));
            }
            if (!$components) {
                $propertyRows = CIBlockElement::GetProperty($kitsIblockId, $productId, "SORT", "ASC", ["CODE" => "COMPONENT_NAME"]);
                while ($property = $propertyRows->Fetch()) {
                    $components[] = $property["VALUE"];
                }
            }
            $item->getPropertyCollection()->setProperty([[
                "NAME" => "Состав комплекта",
                "CODE" => "LBTEX_COMPONENTS",
                "VALUE" => implode("\n", $components),
                "SORT" => 100,
            ]]);
        }
        $item->setField("NAME", $product["NAME"]);
        $item->setField("QUANTITY", $productQuantity);
    }

    if ($action !== "read") {
        $result = $basket->save();
        if (!$result->isSuccess()) {
            basketFailure(422, implode("; ", $result->getErrorMessages()));
        }
    }

    $response = Bitrix\Main\Context::getCurrent()->getResponse();
    $response->setContent(json_encode([
        "success" => true,
        "productId" => $productId,
        "productQuantity" => $productQuantity,
        "quantity" => basketQuantity($basket),
        "items" => basketItems($basket),
        "itemIds" => basketItemIds($basket),
        "added" => $importAdded,
        "notFound" => array_slice($notFound, 0, 20),
    ], JSON_UNESCAPED_UNICODE));
    $response->send();
} catch (Throwable $error) {
    basketFailure(500, "Не удалось обновить корзину");
}
