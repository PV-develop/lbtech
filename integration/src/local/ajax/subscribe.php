<?php
require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

use Bitrix\Main\Loader;

header("Content-Type: application/json; charset=UTF-8");

function subscribeAnswer(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        subscribeAnswer(405, ["success" => false, "error" => "Метод не поддерживается"]);
    }
    if (!check_bitrix_sessid()) {
        subscribeAnswer(403, ["success" => false, "error" => "Сессия устарела. Обновите страницу."]);
    }
    if (trim((string) ($_POST["company"] ?? "")) !== "") {
        subscribeAnswer(400, ["success" => false, "error" => "Не удалось проверить отправку"]);
    }
    $lastRequest = (int) ($_SESSION["LBTEX_SUBSCRIBE_LAST"] ?? 0);
    if ($lastRequest > time() - 10) {
        subscribeAnswer(429, ["success" => false, "error" => "Подождите несколько секунд перед повторной отправкой"]);
    }
    if (!Loader::includeModule("iblock")) {
        subscribeAnswer(500, ["success" => false, "error" => "Не удалось загрузить модуль подписки"]);
    }
    $email = mb_strtolower(trim((string) ($_POST["email"] ?? "")));
    if (mb_strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        subscribeAnswer(422, ["success" => false, "error" => "Укажите корректную почту"]);
    }
    $iblockId = lbtechIblockId("subscriptions");
    if ($iblockId <= 0) {
        subscribeAnswer(500, ["success" => false, "error" => "Хранилище подписок не настроено"]);
    }
    $source = parse_url((string) ($_POST["source"] ?? "/knowledge/"), PHP_URL_PATH) ?: "/knowledge/";
    $source = str_starts_with($source, "/") ? $source : "/knowledge/";
    $existing = CIBlockElement::GetList([], ["IBLOCK_ID" => $iblockId, "NAME" => $email], false, ["nTopCount" => 1], ["ID", "ACTIVE"])->Fetch();
    if ($existing) {
        subscribeAnswer(200, ["success" => true, "duplicate" => true, "message" => "Этот адрес уже есть в списке подписки."]);
    }
    $manager = new CIBlockElement();
    $id = $manager->Add([
        "IBLOCK_ID" => $iblockId,
        "NAME" => $email,
        "ACTIVE" => "Y",
        "PROPERTY_VALUES" => [
            "EMAIL" => $email,
            "SOURCE_PAGE" => $source,
        ],
    ]);
    if (!$id) {
        subscribeAnswer(500, ["success" => false, "error" => "Не удалось сохранить подписку"]);
    }
    $_SESSION["LBTEX_SUBSCRIBE_LAST"] = time();
    subscribeAnswer(201, ["success" => true, "duplicate" => false, "message" => "Адрес сохранён в списке подписки."]);
} catch (Throwable $error) {
    AddMessage2Log("LBTEX subscribe: " . $error->getMessage());
    subscribeAnswer(500, ["success" => false, "error" => "Не удалось сохранить подписку. Попробуйте позже."]);
}
