<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header('Location: index.php?error=missing_fields');
    exit;
}

try {
    $user = create_user($email, $password);
    $_SESSION['user_id'] = (int)$user['id'];
    header('Location: dashboard.php');
    exit;
} catch (Throwable $e) {
    $msg = urlencode($e->getMessage());
    header("Location: index.php?error=$msg");
    exit;
}
