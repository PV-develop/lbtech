<?php
$arUrlRewrite = [
    [
        "CONDITION" => "#^/services/([a-z0-9-]+)/$#",
        "RULE" => "ELEMENT_CODE=$1",
        "ID" => "",
        "PATH" => "/services/detail.php",
    ],
    [
        "CONDITION" => "#^/solutions/([a-z0-9-]+)/$#",
        "RULE" => "ELEMENT_CODE=$1",
        "ID" => "",
        "PATH" => "/solutions/detail.php",
    ],
    [
        "CONDITION" => "#^/knowledge/#",
        "RULE" => "",
        "ID" => "bitrix:news",
        "PATH" => "/knowledge/index.php",
    ],
    [
        "CONDITION" => "#^/catalog/#",
        "RULE" => "",
        "ID" => "bitrix:catalog",
        "PATH" => "/catalog/index.php",
    ],
];
