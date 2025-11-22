<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../includes/functions.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'];
    
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    if ($stmt->execute([$task_id])) {
        setMessage('success', 'Задача успешно удалена');
    } else {
        setMessage('error', 'Ошибка при удалении задачи');
    }
}

redirect('index.php');
?>