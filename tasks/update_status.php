<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../includes/functions.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_id = $_POST['task_id'];
    $status = $_POST['status'];
    
    if (!isAdmin()) {
        $stmt = $pdo->prepare("SELECT id FROM tasks WHERE id = ? AND assigned_to = ?");
        $stmt->execute([$task_id, $_SESSION['user_id']]);
        if (!$stmt->fetch()) {
            setMessage('error', 'У вас нет прав для изменения этой задачи');
            redirect('index.php');
        }
    }
    
    $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $task_id])) {
        setMessage('success', 'Статус задачи обновлен');
    } else {
        setMessage('error', 'Ошибка при обновлении статуса');
    }
}

redirect('index.php');
?>