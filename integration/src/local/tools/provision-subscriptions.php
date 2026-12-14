<?php
if (PHP_SAPI !== "cli") {
    die();
}

try {
    define("NOT_CHECK_PERMISSIONS", true);
    define("NO_AGENT_CHECK", true);
    $_SERVER["DOCUMENT_ROOT"] = dirname(__DIR__, 2);
    require $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
    if (!Bitrix\Main\Loader::includeModule("iblock")) {
        throw new RuntimeException("Модуль iblock недоступен");
    }
    $existing = Bitrix\Iblock\IblockTable::getList([
        "select" => ["ID"],
        "filter" => ["IBLOCK_TYPE_ID" => "lbtech", "CODE" => "subscriptions"],
    ])->fetch();
    $manager = new CIBlock();
    $iblockId = $existing ? (int) $existing["ID"] : $manager->Add([
        "IBLOCK_TYPE_ID" => "lbtech",
        "LID" => ["s1"],
        "CODE" => "subscriptions",
        "NAME" => "Подписки на материалы",
        "ACTIVE" => "Y",
        "SORT" => 100,
        "INDEX_ELEMENT" => "N",
        "INDEX_SECTION" => "N",
        "LIST_PAGE_URL" => "",
        "SECTION_PAGE_URL" => "",
        "DETAIL_PAGE_URL" => "",
    ]);
    if (!$iblockId) {
        throw new RuntimeException("Не удалось создать инфоблок подписок: " . $manager->LAST_ERROR);
    }
    $propertyManager = new CIBlockProperty();
    foreach ([["EMAIL", "Почта"], ["SOURCE_PAGE", "Страница подписки"]] as [$code, $name]) {
        $property = CIBlockProperty::GetList([], ["IBLOCK_ID" => $iblockId, "CODE" => $code])->Fetch();
        if ($property) {
            continue;
        }
        $id = $propertyManager->Add([
            "IBLOCK_ID" => $iblockId,
            "CODE" => $code,
            "NAME" => $name,
            "ACTIVE" => "Y",
            "PROPERTY_TYPE" => "S",
            "IS_REQUIRED" => "N",
            "MULTIPLE" => "N",
            "SORT" => 100,
        ]);
        if (!$id) {
            throw new RuntimeException("Не удалось создать свойство $code: " . $propertyManager->LAST_ERROR);
        }
    }
    echo "Инфоблок подписок готов", PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, get_class($error) . ": " . $error->getMessage() . PHP_EOL);
    exit(1);
}
