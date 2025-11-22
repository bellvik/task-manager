<?php
if (file_exists('config/database.php')) {
    require_once 'config/database.php';
} else {
    die("Файл database.php не найден");
}

if (file_exists('config/auth.php')) {
    require_once 'config/auth.php';
} else {
    die("Файл auth.php не найден");
}

if (isLoggedIn()) {
    header('Location: tasks/');
    exit;
}
?>

<?php 
if (file_exists('includes/header.php')) {
    include 'includes/header.php'; 
} else {
    die("Файл header.php не найден");
}
?>

<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <h1 class="mb-4">Добро пожаловать в Менеджер задач</h1>
        <p class="lead">Система для управления задачами между администраторами и работниками</p>
        
        <div class="mt-5">
            <a href="login.php" class="btn btn-primary btn-lg me-3">Войти</a>
            <a href="register.php" class="btn btn-outline-secondary btn-lg">Зарегистрироваться</a>
        </div>
    </div>
</div>

<?php 
if (file_exists('includes/footer.php')) {
    include 'includes/footer.php'; 
} else {
    die("Файл footer.php не найден");
}
?>