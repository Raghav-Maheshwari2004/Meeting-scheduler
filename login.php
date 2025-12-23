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

$user = verify_login($email, $password);
if ($user) {
    $_SESSION['user_id'] = (int)$user['id'];
    header('Location: dashboard.php');
    exit;
}

header('Location: index.php?error=invalid_credentials');
exit;
