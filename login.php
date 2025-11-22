<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        
        setMessage('success', 'Добро пожаловать, ' . $user['name'] . '!');
        redirect('tasks/');
    } else {
        $error = "Неверный email или пароль";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h2>Вход в систему</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Войти</button>
            <a href="register.php" class="btn btn-link">Нет аккаунта? Зарегистрироваться</a>
        </form>
        
        <div class="mt-4">
            <h6>Тестовые аккаунты:</h6>
            <p><strong>Администратор:</strong><br>
            Email: admin@example.com<br>
            Пароль: password</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>