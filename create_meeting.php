<?php
require_once __DIR__ . '/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$user = current_user();

$title = trim($_POST['title'] ?? '');
$date = trim($_POST['date'] ?? '');
$time = trim($_POST['time'] ?? '');
$duration = isset($_POST['duration']) ? (int)$_POST['duration'] : 0;
$participant_uuid = trim($_POST['participant_uuid'] ?? '');

if ($title === '' || $date === '' || $time === '' || $duration < 1 || $participant_uuid === '') {
    header('Location: dashboard.php?error=invalid_input');
    exit;
}
try {
    storage_create_meeting([
        'title' => $title,
        'date' => $date,
        'time' => $time,
        'duration' => $duration,
        'creator_user_id' => (int)$user['id'],
        'participant_uuid' => $participant_uuid,
    ]);
    header('Location: dashboard.php?saved=1');
    exit;
} catch (Throwable $e) {
    header('Location: dashboard.php?error=save_failed');
    exit;
}
