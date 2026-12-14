<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

use Bitrix\Main\Loader;

header("Content-Type: application/json; charset=UTF-8");

function requestAnswer(int $status, array $payload): void
{
    http_response_code($status);
    $response = Bitrix\Main\Context::getCurrent()->getResponse();
    $response->setContent(json_encode($payload, JSON_UNESCAPED_UNICODE));
    $response->send();
    exit;
}

function requestFail(int $status, string $message): void
{
    requestAnswer($status, ["success" => false, "error" => $message]);
}

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        requestFail(405, "Метод не поддерживается");
    }
    if (!check_bitrix_sessid()) {
        requestFail(403, "Сессия устарела. Обновите страницу.");
    }
    if (!Loader::includeModule("iblock")) {
        requestFail(500, "Не удалось загрузить модуль заявок");
    }
    if (trim((string) ($_POST["company"] ?? "")) !== "") {
        requestFail(400, "Не удалось проверить отправку");
    }
    $lastRequest = (int) ($_SESSION["LBTEX_REQUEST_LAST"] ?? 0);
    if ($lastRequest > time() - 10) {
        requestFail(429, "Подождите несколько секунд перед повторной отправкой");
    }

    $requestType = (string) ($_POST["request_type"] ?? "specification");
    $requestType = in_array($requestType, ["specification", "custom", "consultation", "support", "partnership", "tender"], true) ? $requestType : "specification";
    $name = trim((string) ($_POST["name"] ?? ""));
    $organization = trim((string) ($_POST["organization"] ?? ""));
    $contact = trim((string) ($_POST["contact"] ?? ""));
    $consent = (string) ($_POST["consent"] ?? "");
    if ($requestType === "partnership") {
        if (mb_strlen($organization) < 2 || mb_strlen($organization) > 200) {
            requestFail(422, "Укажите компанию");
        }
        if (trim((string) ($_POST["task"] ?? "")) === "") {
            requestFail(422, "Расскажите о компании и продукте");
        }
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 150) {
        requestFail(422, "Укажите имя");
    }
    if (mb_strlen($contact) < 3 || mb_strlen($contact) > 250) {
        requestFail(422, "Укажите телефон или почту");
    }
    if (!in_array($consent, ["1", "Y", "on"], true)) {
        requestFail(422, "Нужно согласие на обработку персональных данных");
    }
    $site = trim((string) ($_POST["site"] ?? ""));
    if ($site !== "" && (mb_strlen($site) > 500 || filter_var($site, FILTER_VALIDATE_URL) === false)) {
        requestFail(422, "Укажите корректный адрес сайта");
    }
    $inn = preg_replace("/\D/", "", (string) ($_POST["inn"] ?? ""));
    if ($inn !== "" && !in_array(strlen($inn), [10, 12], true)) {
        requestFail(422, "ИНН должен содержать 10 или 12 цифр");
    }
    $iblockId = lbtechIblockId("requests");
    if ($iblockId <= 0) {
        requestFail(500, "Хранилище заявок не настроено");
    }

    $fileId = 0;
    if (isset($_FILES["spec_file"]) && $_FILES["spec_file"]["error"] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES["spec_file"];
        if ($file["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($file["tmp_name"])) {
            requestFail(422, "Не удалось загрузить файл");
        }
        if ((int) $file["size"] > 10 * 1024 * 1024) {
            requestFail(422, "Размер файла не должен превышать 10 МБ");
        }
        $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($extension, ["xls", "xlsx", "pdf", "dwg", "step", "stp"], true)) {
            requestFail(422, "Допустимы только файлы .xls, .xlsx, .pdf, .dwg, .step и .stp");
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
            "dwg" => substr($signature, 0, 4) === "AC10",
            "step", "stp" => $signature === "ISO-",
            default => false,
        };
        if (!$validSignature) {
            requestFail(422, "Содержимое файла не соответствует его формату");
        }
        $fileId = (int) CFile::SaveFile($file, "requests");
        if ($fileId <= 0) {
            requestFail(422, "Не удалось сохранить файл");
        }
    }

    $source = (string) ($_POST["source"] ?? "/");
    $sourcePath = parse_url($source, PHP_URL_PATH) ?: "/";
    $sourcePath = str_starts_with($sourcePath, "/") ? $sourcePath : "/";
    if (in_array($requestType, ["consultation", "support"], true) && trim((string) ($_POST["task"] ?? "")) === "") {
        requestFail(422, $requestType === "consultation" ? "Опишите задачу инженеру" : "Напишите текст обращения");
    }
    $properties = [
        "FULL_NAME" => $name,
        "CONTACT" => $contact,
        "CONSENT" => "Y",
        "SOURCE_PAGE" => $sourcePath,
        "REQUEST_TYPE" => $requestType,
        "ORGANIZATION" => $organization,
        "SITE" => $site,
        "INN" => $inn,
        "SPEC_FILE" => $fileId ? CFile::MakeFileArray($fileId) : null,
    ];
    foreach ([
        "source-query" => "SOURCE_QUERY",
        "articles" => "ARTICLES",
        "type" => "PRODUCT_TYPE",
        "wavelength" => "WAVELENGTH",
        "power" => "POWER",
        "budget" => "BUDGET",
        "topic" => "TOPIC",
        "order" => "ORDER_NUMBER",
        "country" => "COUNTRY",
        "size" => "SIZE",
        "material" => "MATERIAL",
        "coating" => "COATING",
        "circulation" => "CIRCULATION",
        "task" => "TASK",
        "deadline" => "DEADLINE",
    ] as $field => $code) {
        $properties[$code] = mb_substr(trim((string) ($_POST[$field] ?? "")), 0, 5000);
    }
    $scenario = (string) ($_POST["scenario"] ?? "");
    $properties["SCENARIO"] = in_array($scenario, ["article", "parameters", "drawing"], true) ? $scenario : "";
    $element = new CIBlockElement();
    $requestId = $element->Add([
        "IBLOCK_ID" => $iblockId,
        "NAME" => match ($requestType) {
            "custom" => "Подбор позиции от " . $name,
            "consultation" => "Консультация от " . $name,
            "support" => "Обращение от " . $name,
            "partnership" => "Партнёрство от " . $organization,
            "tender" => "Заявка на КП от " . $name,
            default => "Спецификация от " . $name,
        },
        "ACTIVE" => "Y",
        "PROPERTY_VALUES" => $properties,
    ]);
    if (!$requestId) {
        if ($fileId) {
            CFile::Delete($fileId);
        }
        requestFail(500, "Не удалось сохранить заявку");
    }
    $_SESSION["LBTEX_REQUEST_LAST"] = time();
    requestAnswer(201, ["success" => true, "id" => (int) $requestId]);
} catch (Throwable $error) {
    AddMessage2Log("LBTEX request: " . $error->getMessage());
    requestFail(500, "Не удалось сохранить заявку. Попробуйте позже.");
}
