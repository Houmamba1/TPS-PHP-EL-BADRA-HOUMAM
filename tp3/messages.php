<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$file = __DIR__ . '/messages.json';
$messages = [];

if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true);
    if (is_array($data)) {
        $messages = array_slice($data, -50);
    }
}

echo json_encode($messages, JSON_UNESCAPED_UNICODE);
