<?php
/**
 * API Test va Misollar
 * 
 * Bu fayl API-ni test qilish uchun foydalaniladi.
 * Run: php test.php
 */

require 'config.php';
require 'TaskAPI.php';

$api = new TaskAPI($db->getPDO());

echo "=== VAZIFALAR API TEST ===\n\n";

// 1. Yangi vazifa qo'shish
echo "1. YANGI VAZIFA QO'SHISH\n";
$result = $api->createTask([
    'title' => 'Loyihani tugatish',
    'description' => 'PHP-da REST API-ni yaratish',
    'priority' => 'high'
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n\n";

// 2. Yana bir vazifa qo'shish
$result2 = $api->createTask([
    'title' => 'Dokumentatsiya yozish',
    'description' => 'API hujjatlamasini yozish',
    'priority' => 'normal'
]);
echo "Ikkinchi vazifa qo'shildi\n\n";

// 3. Barcha vazifalarni olish
echo "2. BARCHA VAZIFALARNI OLISH\n";
$tasks = $api->getTasks();
echo json_encode($tasks, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n\n";

// 4. Bitta vazifani olish
if (!empty($tasks)) {
    echo "3. BITTA VAZIFANI OLISH (ID: {$tasks[0]['id']})\n";
    $task = $api->getTask($tasks[0]['id']);
    echo json_encode($task, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n\n";
    
    // 5. Vazifani yangilash
    echo "4. VAZIFANI YANGILASH\n";
    $updated = $api->updateTask($tasks[0]['id'], [
        'status' => 'completed',
        'priority' => 'low'
    ]);
    echo json_encode($updated, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n\n";
}

// 6. Kutayotgan vazifalarni filtrlash
echo "5. STATUSGA ASOSAN FILTRLASH\n";
$pending = $api->getTasks('pending');
echo "Kutayotgan vazifalar soni: " . count($pending) . "\n";
echo json_encode($pending, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n\n";

// 7. Bajarilgan vazifalarni filtrlash
$completed = $api->getTasks('completed');
echo "Bajarilgan vazifalar soni: " . count($completed) . "\n";
echo json_encode($completed, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n\n";

echo "=== TEST TUGATILDI ===\n";
?>
