<?php
if (PHP_SAPI !== "cli") {
    die();
}

try {
    $_SERVER["DOCUMENT_ROOT"] = dirname(__DIR__, 2);
    require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";

    $site = CSite::GetList($by = "sort", $order = "asc", ["ACTIVE" => "Y"])->Fetch();
    if (!$site) {
        throw new RuntimeException("Активный сайт не найден");
    }

    $siteManager = new CSite();
    $result = $siteManager->Update($site["LID"], [
        "TEMPLATE" => [
            [
                "TEMPLATE" => "lbtech",
                "SORT" => 1,
                "CONDITION" => "",
            ],
        ],
    ]);

    if (!$result) {
        $exception = $APPLICATION->GetException();
        throw new RuntimeException($exception ? $exception->GetString() : "Не удалось назначить шаблон");
    }

    $config = Bitrix\Main\Config\Configuration::getInstance();
    $exceptionHandling = $config->get("exception_handling");
    $exceptionHandling["debug"] = true;
    unset($exceptionHandling["value"]);
    Bitrix\Main\Config\Configuration::setValue("exception_handling", $exceptionHandling);
    $cacheFlags = $config->get("cache_flags");
    $cacheFlags["use_tags"] = true;
    unset($cacheFlags["value"]);
    Bitrix\Main\Config\Configuration::setValue("cache_flags", $cacheFlags);
    Bitrix\Main\Config\Option::set("sale", "save_anonymous_fuser_cookie", "Y");

    echo "Шаблон lbtech назначен сайту ", $site["LID"], PHP_EOL;
    echo "Режим debug и тегированный кеш включены", PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ": " . $error->getMessage() . PHP_EOL);
    exit(1);
}
