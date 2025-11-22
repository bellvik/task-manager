<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../includes/functions.php';
requireAdmin();

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$task_id = $_GET['id'];
$users = getUsers($pdo);


$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$task_id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    setMessage('error', 'Задача не найдена');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $assigned_to = $_POST['assigned_to'];
    
    $errors = [];
    
    if (empty($title)) {
        $errors[] = "Название задачи обязательно";
    }
    
    if (empty($description)) {
        $errors[] = "Описание задачи обязательно";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, assigned_to = ? WHERE id = ?");
        if ($stmt->execute([$title, $description, $assigned_to, $task_id])) {
            setMessage('success', 'Задача успешно обновлена');
            redirect('index.php');
        } else {
            $errors[] = "Ошибка при обновлении задачи";
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2>Редактировать задачу</h2>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Название задачи</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= old('title') ?: $task['title'] ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Описание задачи</label>
                <textarea class="form-control" id="description" name="description" rows="4" required><?= old('description') ?: $task['description'] ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="assigned_to" class="form-label">Назначить работнику</label>
                <select class="form-select" id="assigned_to" name="assigned_to" required>
                    <option value="">Выберите работника</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>" <?= (old('assigned_to') ?: $task['assigned_to']) == $user['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Обновить задачу</button>
            <a href="index.php" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>