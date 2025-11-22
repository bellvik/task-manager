<?php
require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../includes/functions.php';
requireAdmin();

$users = getUsers($pdo);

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
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description, assigned_to, created_by) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $assigned_to, $_SESSION['user_id']])) {
            setMessage('success', 'Задача успешно создана');
            redirect('index.php');
        } else {
            $errors[] = "Ошибка при создании задачи";
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2>Создать задачу</h2>
        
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
                <input type="text" class="form-control" id="title" name="title" value="<?= old('title') ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Описание задачи</label>
                <textarea class="form-control" id="description" name="description" rows="4" required><?= old('description') ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="assigned_to" class="form-label">Назначить работнику</label>
                <select class="form-select" id="assigned_to" name="assigned_to" required>
                    <option value="">Выберите работника</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['id'] ?>" <?= old('assigned_to') == $user['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Создать задачу</button>
            <a href="index.php" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>