<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/storage.php';
require_login();

header('Content-Type: application/json');

// Get the raw POST data
$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    // If JSON decode fails, try getting form data
    $input = $_POST;
}

$user = current_user();

// Get meeting ID and status from input
$meeting_id = $input['id'] ?? null;
$status = $input['status'] ?? '';

// Validate input
if (!$meeting_id || !in_array($status, ['accepted', 'declined'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

try {
    // Get the meeting with user validation
    $meeting = storage_get_meeting_by_id_and_user((int)$meeting_id, (int)$user['id']);
    if (!$meeting) {
        throw new RuntimeException('Meeting not found or you are not authorized');
    }
    
    // Verify the current user is the participant of this meeting
    if ((int)$meeting['participant_user_id'] !== (int)$user['id']) {
        throw new RuntimeException('You are not authorized to update this meeting');
    }
    
    // Update the meeting status
    $result = storage_update_meeting_status((int)$meeting_id, $status, (int)$user['id']);
    
    if ($result === null) {
        throw new RuntimeException('Failed to update meeting status');
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Meeting request ' . $status . ' successfully'
    ]);
    
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => $e->getMessage()
    ]);
}
