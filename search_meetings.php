<?php
require_once __DIR__ . '/auth.php';
require_login();

header('Content-Type: application/json');

$user = current_user();
$searchTerm = trim($_GET['q'] ?? '');

// Get all meetings for the user
$allMeetings = storage_get_meetings_for_user((int)$user['id']);

$filteredMeetings = [];

foreach ($allMeetings as $meeting) {
    // Skip if user is not the creator or participant
    $isCreator = (int)$meeting['creator_user_id'] === (int)$user['id'];
    $isParticipant = (int)($meeting['participant_user_id'] ?? 0) === (int)$user['id'];
    
    if (!$isCreator && !$isParticipant) {
        continue;
    }
    
    // Get participant info if available
    $participantEmail = '';
    if (isset($meeting['participant_user_id'])) {
        $participant = storage_find_user_by_id((int)$meeting['participant_user_id']);
        $participantEmail = $participant['email'] ?? '';
    }
    
    // Check if search term matches any of the fields
    $titleMatch = stripos($meeting['title'] ?? '', $searchTerm) !== false;
    $durationMatch = stripos((string)($meeting['duration'] ?? ''), $searchTerm) !== false;
    $emailMatch = $participantEmail && stripos($participantEmail, $searchTerm) !== false;
    
    if ($titleMatch || $durationMatch || $emailMatch) {
        $filteredMeetings[] = [
            'id' => $meeting['id'],
            'title' => $meeting['title'],
            'date' => $meeting['date'],
            'time' => $meeting['time'],
            'duration' => $meeting['duration'],
            'status' => $meeting['status'],
            'participant_email' => $participantEmail,
            'is_creator' => $isCreator
        ];
    }
}

echo json_encode(['success' => true, 'meetings' => $filteredMeetings]);
