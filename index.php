<?php
header('Content-Type: application/json; charset=utf-8');

require 'config.php';
require 'TaskAPI.php';

// CORS sozlamalari
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$api = new TaskAPI($db->getPDO());
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Yo'lni tahlil qilish
preg_match('/\/api\/tasks\/?(\d+)?/', $request, $matches);
$id = $matches[1] ?? null;

// JSON ma'lumotlarini o'qish
$input = json_decode(file_get_contents('php://input'), true);

try {
    if (strpos($request, '/api/tasks') === 0) {
        
        if ($method === 'GET') {
            if ($id) {
                $task = $api->getTask($id);
                echo $task ? json_encode($task) : json_encode(['error' => 'Vazifa topilmadi']);
            } else {
                $status = $_GET['status'] ?? null;
                echo json_encode($api->getTasks($status));
            }
        }
        
        elseif ($method === 'POST') {
            if (!$input || !isset($input['title'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Sarlavha majburiy']);
            } else {
                echo json_encode($api->createTask($input));
            }
        }
        
        elseif ($method === 'PUT') {
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID majburiy']);
            } else {
                echo json_encode($api->updateTask($id, $input));
            }
        }
        
        elseif ($method === 'DELETE') {
            if (!$id) {
                http_response_code(400);
                echo json_encode(['error' => 'ID majburiy']);
            } else {
                echo json_encode($api->deleteTask($id));
            }
        }
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Yo\'l topilmadi']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
