<?php
$jsonData = file_get_contents(__DIR__ . '\\mock_deals.json');
$deals = json_decode($jsonData, true);

include __DIR__ . "\\layout.php";

