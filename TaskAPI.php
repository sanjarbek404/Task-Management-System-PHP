<?php
// Vazifalar API

class TaskAPI {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Barcha vazifalarni olish
    public function getTasks($status = null) {
        $sql = "SELECT * FROM tasks";
        if ($status) {
            $sql .= " WHERE status = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$status]);
        } else {
            $stmt = $this->pdo->query($sql);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Bitta vazifa olish
    public function getTask($id) {
        $sql = "SELECT * FROM tasks WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Vazifa qo'shish
    public function createTask($data) {
        $sql = "INSERT INTO tasks (title, description, priority) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['title'] ?? '',
            $data['description'] ?? '',
            $data['priority'] ?? 'normal'
        ]);
        
        return [
            'id' => $this->pdo->lastInsertId(),
            'message' => 'Vazifa muvaffaqiyatli yaratildi'
        ];
    }
    
    // Vazifa yangilash
    public function updateTask($id, $data) {
        $fields = [];
        $values = [];
        
        if (isset($data['title'])) {
            $fields[] = "title = ?";
            $values[] = $data['title'];
        }
        if (isset($data['description'])) {
            $fields[] = "description = ?";
            $values[] = $data['description'];
        }
        if (isset($data['status'])) {
            $fields[] = "status = ?";
            $values[] = $data['status'];
        }
        if (isset($data['priority'])) {
            $fields[] = "priority = ?";
            $values[] = $data['priority'];
        }
        
        if (empty($fields)) {
            return ['error' => 'Hech qanday maydon yo\'q'];
        }
        
        $fields[] = "updated_at = CURRENT_TIMESTAMP";
        $values[] = $id;
        
        $sql = "UPDATE tasks SET " . implode(", ", $fields) . " WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        
        return ['message' => 'Vazifa yangilandi'];
    }
    
    // Vazifa o'chirish
    public function deleteTask($id) {
        $sql = "DELETE FROM tasks WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return ['message' => 'Vazifa o\'chirildi'];
    }
}
?>
