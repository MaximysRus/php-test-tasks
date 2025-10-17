<?php
$jsonData = file_get_contents(__DIR__ . '\\mock_data.json');

$dataArray = json_decode($jsonData, true);

$users = $dataArray['users'];

$deals = $dataArray['deals'];

echo "==========Пользователи==============\n";
foreach($users as $user)
    echo sprintf("Имя пользователя: %s Почта пользователя: %s\n", $user['NAME'], $user['EMAIL']);
echo "====================================\n";

$wonDeals = array_filter($deals, fn($a) => $a['STATUS'] === 'WON');

echo "==========Won сделки==============\n";
foreach ($wonDeals as $deal)
{
    echo sprintf("Название сделки: %s Количество: %s\n", $deal['TITLE'], $deal['AMOUNT']);
}
echo "====================================\n";