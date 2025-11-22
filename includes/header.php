<?php 
if (file_exists(__DIR__ . '/../config/auth.php')) {
    require_once __DIR__ . '/../config/auth.php';
} else {
    die("Файл auth.php не найден. Проверьте структуру папок.");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Менеджер задач</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Менеджер задач</a>
            
            <?php if (isLoggedIn()): ?>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <?= htmlspecialchars($_SESSION['name']) ?> (<?= $_SESSION['role'] === 'admin' ? 'Администратор' : 'Работник' ?>)
                </span>
                <a class="nav-link" href="../logout.php">Выйти</a>
            </div>
            <?php else: ?>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../login.php">Войти</a>
                <a class="nav-link" href="../register.php">Регистрация</a>
            </div>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container mt-4">
        <?php 
        if (function_exists('showMessage')) {
            showMessage();
        }
        ?>