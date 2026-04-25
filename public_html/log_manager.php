<?php
$logDir = 'logs/';
if (!is_dir($logDir)) mkdir($logDir, 0777, true);

// Име на файла за текущия ден
$filename = $logDir . 'fire_log_' . date('Y-m-d') . '.json';

// Зареждане на текущите данни
$currentData = file_exists($filename) ? json_decode(file_get_contents($filename), true) : [];

// Получаване на данни от картата
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

if ($action === 'add') {
    $currentData[] = $input['data'];
} elseif ($action === 'remove') {
    $idToRemove = $input['id'];
    $currentData = array_filter($currentData, function($item) use ($idToRemove) {
        return $item['id'] !== $idToRemove;
    });
    $currentData = array_values($currentData); // Re-index
}

// Запис обратно във файла
file_put_contents($filename, json_encode($currentData, JSON_PRETTY_PRINT));

// Връщане на обновения списък към картата
header('Content-Type: application/json');
echo json_encode($currentData);
?>