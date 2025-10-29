<?php

header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(["status" => "error", "message" => "Немає даних"]);
    exit;
}

// Перезаписуємо файл — лише остання версія
$file = 'data.json';
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(["status" => "ok", "message" => "Карусель збережено успішно"]);
?>

