<?php
require_once __DIR__ . '/vendor/autoload.php';
session_start();
require_once __DIR__ . '/ApiClient.php';

header('Content-Type: application/json; charset=utf-8');

$api = new ApiClient();
$url = 'https://data.gov.ru/opendata/7705846236-blagoorg/data-20200214T0000.json';
$apiData = $api->request($url);

// Ограничиваем
if (!isset($apiData['error']) && is_array($apiData)) {
    $apiData = array_slice($apiData, 0, 3);
}

echo json_encode($apiData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit();
?>