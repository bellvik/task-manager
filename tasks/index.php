<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../includes/functions.php';
requireAuth();

if (isAdmin()) {
    $stmt = $pdo->prepare("
        SELECT t.*, u1.name as assigned_name, u2.name as creator_name 
        FROM tasks t 
        LEFT JOIN users u1 ON t.assigned_to = u1.id 
        LEFT JOIN users u2 ON t.created_by = u2.id 
        ORDER BY t.created_at DESC
    ");
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("
        SELECT t.*, u1.name as assigned_name, u2.name as creator_name 
        FROM tasks t 
        LEFT JOIN users u1 ON t.assigned_to = u1.id 
        LEFT JOIN users u2 ON t.created_by = u2.id 
        WHERE t.assigned_to = ? 
        ORDER BY t.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
}

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Задачи</h1>
    <?php if (isAdmin()): ?>
        <a href="create.php" class="btn btn-primary">Создать задачу</a>
    <?php endif; ?>
</div>

<?php if (empty($tasks)): ?>
    <div class="alert alert-info">Задачи не найдены</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Статус</th>
                    <th>Назначена</th>
                    <th>Создана</th>
                    <?php if (isAdmin()): ?>
                        <th>Действия</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                <tr>
                    <td><?= htmlspecialchars($task['title']) ?></td>
                    <td><?= htmlspecialchars($task['description']) ?></td>
                    <td>
                        <?php if (!isAdmin() && $task['assigned_to'] == $_SESSION['user_id']): ?>
                            <form action="update_status.php" method="POST" class="d-inline">
                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                    <option value="pending" <?= $task['status'] === 'pending' ? 'selected' : '' ?>>Ожидает</option>
                                    <option value="in_progress" <?= $task['status'] === 'in_progress' ? 'selected' : '' ?>>В работе</option>
                                    <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : '' ?>>Завершена</option>
                                </select>
                            </form>
                        <?php else: ?>
                            <span class="badge bg-<?= 
                                $task['status'] === 'completed' ? 'success' : 
                                ($task['status'] === 'in_progress' ? 'warning' : 'secondary')
                            ?>">
                                <?= $task['status'] === 'pending' ? 'Ожидает' : 
                                    ($task['status'] === 'in_progress' ? 'В работе' : 'Завершена') ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($task['assigned_name']) ?></td>
                    <td><?= htmlspecialchars($task['creator_name']) ?></td>
                    <?php if (isAdmin()): ?>
                        <td>
                            <a href="edit.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-primary">Редактировать</a>
                            <form action="delete.php" method="POST" class="d-inline">
                                <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить задачу?')">Удалить</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>