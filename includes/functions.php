<?php
function redirect($url) {
    header("Location: $url");
    exit;
}

function old($field) {
    return $_POST[$field] ?? '';
}

function setMessage($type, $message) {
    $_SESSION['message'] = ['type' => $type, 'text' => $message];
}

function showMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        echo "<div class='alert alert-{$message['type']}'>{$message['text']}</div>";
        unset($_SESSION['message']);
    }
}

function getUsers($pdo) {
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE role = 'worker'");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>