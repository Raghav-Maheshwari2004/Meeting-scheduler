<?php


declare(strict_types=1);

require_once __DIR__ . '/storage.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_user(): ?array {
    if (!empty($_SESSION['user_id'])) {
        $u = storage_find_user_by_id((int)$_SESSION['user_id']);
        if (!$u) return null;
        
        return [
            'id' => (int)$u['id'],
            'uuid' => $u['uuid'],
            'email' => $u['email'],
            'created_at' => $u['created_at'] ?? ''
        ];
    }
    return null;
}

function require_login(): void {
    if (!current_user()) {
        header('Location: index.php');
        exit;
    }
}

function find_user_by_email(string $email): ?array {
    return storage_find_user_by_email($email);
}

function find_user_by_uuid(string $uuid): ?array {
    return storage_find_user_by_uuid($uuid);
}

function create_user(string $email, string $password): array {
    $user = storage_create_user($email, $password);
    return ['id' => (int)$user['id'], 'uuid' => $user['uuid'], 'email' => $user['email']];
}

function verify_login(string $email, string $password): ?array {
    return storage_verify_login($email, $password);
}
