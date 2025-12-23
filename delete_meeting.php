<?php
require_once __DIR__ . '/auth.php';
require_login();

header('Content-Type: application/json');

$user = current_user();
$input = json_decode(file_get_contents('php://input'), true);
$meeting_id = isset($input['id']) ? (int)$input['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);

if (!$meeting_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid meeting ID']);
    exit;
}

try {
    // Verify the meeting exists and the user has permission to delete it
    $meeting = storage_get_meeting_by_id($meeting_id);
    if (!$meeting) {
        throw new RuntimeException('Meeting not found');
    }
    
    // Only the creator or the participant can delete the meeting
    if ((int)$meeting['creator_user_id'] !== (int)$user['id'] && 
        (int)$meeting['participant_user_id'] !== (int)$user['id']) {
            }
    
    // Delete the meeting
    storage_delete_meeting($meeting_id, (int)$user['id']);
    
    echo json_encode(['success' => true]);
    
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}