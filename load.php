<?php
// load.php
header('Content-Type: application/json');

$file ='data.json';
if (!file_exists($file)) {
    echo json_encode([]); // порожній масив, якщо немає файлу
    exit;
}
$body = file_get_contents($file);
if ($body === false) { echo json_encode([]); exit; }
$data = json_decode($body, true);
if ($data === null) { echo json_encode([]); exit; }
echo json_encode($data);


