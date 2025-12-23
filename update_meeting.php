<?php
require_once __DIR__ . '/auth.php';
require_login();

header('Content-Type: application/json');

$user = current_user();
$meeting_id = $_POST['meeting_id'] ?? 0;

if (!$meeting_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid meeting ID']);
    exit;
}

try {
    // Get the existing meeting
    $meeting = storage_get_meeting_by_id_and_user((int)$meeting_id, (int)$user['id']);
    
    if (!$meeting) {
        throw new RuntimeException('Meeting not found or you do not have permission to edit it');
    }
    
    // Only allow editing if the meeting is pending or the user is the creator
    $canEdit = ($meeting['status'] === 'pending') || ((int)$meeting['creator_user_id'] === (int)$user['id']);
    
    if (!$canEdit) {
        throw new RuntimeException('You are not authorized to edit this meeting');
    }
    
    // Validate input
    $title = trim($_POST['title'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $duration = isset($_POST['duration']) ? (int)$_POST['duration'] : 0;
    
    if ($title === '' || $date === '' || $time === '' || $duration < 1) {
        throw new InvalidArgumentException('Please fill in all required fields');
    }
    
    // Load the data
    $data = load_data();
    
    // Find and update the meeting
    $updated = false;
    foreach ($data['meetings'] as &$m) {
        if ((int)$m['id'] === (int)$meeting_id) {
            $m['title'] = $title;
            $m['date'] = $date;
            $m['time'] = $time;
            $m['duration'] = $duration;
            $m['updated_at'] = now_iso();
            
            // If the meeting was declined and is being updated, reset status to pending
            if ($m['status'] === 'declined') {
                $m['status'] = 'pending';
            }
            
            $updated = true;
            break;
        }
    }
    
    if (!$updated) {
        throw new RuntimeException('Failed to update meeting');
    }
    
    save_data($data);
    
    echo json_encode(['success' => true]);
    
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
