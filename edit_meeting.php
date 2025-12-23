<?php
require_once __DIR__ . '/auth.php';
require_login();

$user = current_user();
$meeting_id = $_GET['id'] ?? 0;

if (!$meeting_id) {
    header('Location: dashboard.php?error=invalid_id');
    exit;
}

$meeting = storage_get_meeting_by_id_and_user((int)$meeting_id, (int)$user['id']);

if (!$meeting) {
    header('Location: dashboard.php?error=meeting_not_found');
    exit;
}

// Only allow editing if the meeting is pending or the user is the creator
$canEdit = ($meeting['status'] === 'pending') || ((int)$meeting['creator_user_id'] === (int)$user['id']);

if (!$canEdit) {
    header('Location: dashboard.php?error=not_authorized');
    exit;
}

// Get participant details
$participant = storage_find_user_by_id((int)$meeting['participant_user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Meeting </title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header class="header">
      <div>
        <h1>Edit Meeting</h1>
      </div>
      <div class="actions">
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
      </div>
    </header>

    <div class="card">
      <form id="editMeetingForm" method="post" action="update_meeting.php">
        <input type="hidden" name="meeting_id" value="<?php echo $meeting['id']; ?>">
        
        <label>Title
          <input type="text" name="title" value="<?php echo htmlspecialchars($meeting['title']); ?>" required />
        </label>
        
        <div class="row">
          <label>Date
            <input type="date" name="date" value="<?php echo htmlspecialchars($meeting['date']); ?>" required />
          </label>
          <label>Time
            <input type="time" name="time" value="<?php echo htmlspecialchars($meeting['time']); ?>" required />
          </label>
          <label>Duration (minutes)
            <input type="number" name="duration" min="1" max="1440" value="<?php echo (int)$meeting['duration']; ?>" required />
          </label>
        </div>
        
        <label>Participant
          <input type="text" value="<?php 
            echo $participant 
              ? htmlspecialchars($participant['email'] . ' (' . $participant['uuid'] . ')')
              : htmlspecialchars('ID: ' . $meeting['participant_uuid']);
          ?>" disabled />
        </label>
        
        <div class="form-actions">
          <button type="submit" class="btn">Update Meeting</button>
          <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.getElementById('editMeetingForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      
      const form = e.target;
      const formData = new FormData(form);
      
      try {
        const response = await fetch(form.action, {
          method: 'POST',
          body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
          window.location.href = 'dashboard.php?updated=1';
        } else {
          alert(result.message || 'Failed ');
        }
      } catch (error) {
        console.error('Error:', error);
        alert('An error occurred while updating the meeting');
      }
    });
  </script>
</body>
</html>
