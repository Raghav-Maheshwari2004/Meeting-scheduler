<?php
require_once __DIR__ . '/auth.php';
require_login();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard - Meeting Scheduler</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header class="header">
      <div>
        <h1>Dashboard</h1>
        <p>Logged in as <strong><?php echo htmlspecialchars($user['email']); ?></strong></p>
        <p>Your unique ID: <code><?php echo htmlspecialchars($user['uuid']); ?></code></p>
      </div>
      <div class="actions">
        <a href="index.php" class="btn">Home</a>
        <a href="logout.php" class="btn btn-secondary">Logout</a>
      </div>
    </header>

    <div class="grid">
      <div class="card">
        <h2>Create a Meeting</h2>
        <form method="post" action="create_meeting.php">
          <label>Title
            <input type="text" name="title" required />
          </label>
          <div class="row">
            <label>Date
              <input type="date" name="date" required />
            </label>
            <label>Time
              <input type="time" name="time" required />
            </label>
            <label>Duration (minutes)
              <input type="number" name="duration" min="1" max="1440" required />
            </label>
          </div>
          <label>Other Person's ID (UUID)
            <input type="text" name="participant_uuid" placeholder="e.g. ab12cd34" required />
          </label>
          <button type="submit" class="btn">Book Meeting</button>
          </form>
      </div>

      <div class="card">
        <h2>Meetings</h2>
        
        <?php
        $allMeetings = storage_get_meetings_for_user((int)$user['id']);
        $myMeetings = array_values(array_filter($allMeetings, function ($m) use ($user) {
            return (int)($m['creator_user_id'] ?? 0) === (int)$user['id'];
        }));
        $meetingRequests = array_values(array_filter($allMeetings, function ($m) use ($user) {
            return (int)($m['participant_user_id'] ?? 0) === (int)$user['id'] && ($m['status'] ?? '') === 'pending';
        }));
        $acceptedMeetings = array_values(array_filter($allMeetings, function ($m) use ($user) {
            return ((int)($m['creator_user_id'] ?? 0) === (int)$user['id'] || (int)($m['participant_user_id'] ?? 0) === (int)$user['id']) && ($m['status'] ?? '') === 'accepted';
        }));
        ?>
        
        <div class="sections-container">
          <div class="section">
            <h3>My Meetings</h3>
            <div class="table-wrap">
              <table id="meetingsTable">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Duration</th>
                    <th>With</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($acceptedMeetings)): ?>
                    <tr>
                      <td colspan="7" style="color:#667085;">No accepted meetings yet.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($acceptedMeetings as $m): ?>
                      <?php
                      $isCreator = (int)$m['creator_user_id'] === (int)$user['id'];
                      $participantId = $isCreator ? (int)$m['participant_user_id'] : (int)$m['creator_user_id'];
                      $pUser = storage_find_user_by_id($participantId);
                      $participantLabel = $pUser ? ($pUser['email'] ?? 'Unknown') : 'Unknown';
                      
                      $status = $m['status'] ?? 'pending';
                      $statusClass = $status === 'accepted' ? 'status-accepted' : 
                                  ($status === 'declined' ? 'status-declined' : 'status-pending');
                    ?>
                    <tr data-id="<?php echo $m['id']; ?>">
                      <td><?php echo htmlspecialchars($m['title']); ?></td>
                      <td><?php echo htmlspecialchars($m['date']); ?></td>
                      <td><?php echo date('h:i A', strtotime($m['time'])); ?></td>
                      <td><?php echo (int)$m['duration']; ?> min</td>
                      <td><?php echo htmlspecialchars($participantLabel); ?></td>
                      <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo ucfirst($status); ?></span></td>
                      <td>
                        <button class="btn btn-small" onclick="editMeeting(<?php echo $m['id']; ?>)">Edit</button>
                        <button class="btn btn-small btn-danger" onclick="deleteMeeting(<?php echo $m['id']; ?>)">Delete</button>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
          
          <div class="section">
            <h3>Meeting Requests (<?php echo count($meetingRequests); ?>)</h3>
            <div class="table-wrap">
              <table id="requestsTable">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Duration</th>
                    <th>From</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($meetingRequests)): ?>
                    <tr>
                      <td colspan="6" style="color:#667085;">No meeting requests.</td>
                    </tr>
                  <?php else: ?>
                  <?php foreach ($meetingRequests as $m): ?>
                    <?php
                    $creator = storage_find_user_by_id((int)$m['creator_user_id']);
                    $creatorName = $creator ? $creator['email'] : 'Unknown';
                    ?>
                    <tr data-id="<?php echo $m['id']; ?>">
                      <td><?php echo htmlspecialchars($m['title']); ?></td>
                      <td><?php echo htmlspecialchars($m['date']); ?></td>
                      <td><?php echo date('h:i A', strtotime($m['time'])); ?></td>
                      <td><?php echo $m['duration']; ?> min</td>
                      <td><?php echo htmlspecialchars($creatorName); ?></td>
                      <td>
                        <button class="btn btn-small" onclick="respondToRequest(<?php echo $m['id']; ?>, 'accepted')">Accept</button>
                        <button class="btn btn-small btn-danger" onclick="respondToRequest(<?php echo $m['id']; ?>, 'declined')">Decline</button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
      </div>
    </div>

    <!-- Search Form -->
    <div class="card search-box">
      <h2>Search Meetings</h2>
      <div class="search-container">
        <input type="text" id="searchInput" placeholder="Search by title, date, or participant..." onkeyup="searchMeetings()">
      </div>
    </div>

    <style>
      :root {
        --primary-color: #4f46e5;
        --primary-hover: #4338ca;
        --secondary-color: #6b7280;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --light-bg: #f9fafb;
        --card-bg: #ffffff;
        --border-color: #e5e7eb;
        --text-primary: #111827;
        --text-secondary: #4b5563;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --transition: all 0.2s ease-in-out;
      }

      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        background-color: #f3f4f6;
        color: var(--text-primary);
        line-height: 1.6;
      }

      .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem;
      }

      .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding: 1.5rem 0;
        border-bottom: 1px solid var(--border-color);
      }

      h1 {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
      }

      h2 {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 1.5rem;
      }

      .grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
        margin-bottom: 2rem;
      }

      .card {
        background-color: var(--card-bg);
        border-radius: 0.75rem;
        padding: 1.5rem;
        box-shadow: var(--shadow);
        transition: var(--transition);
      }

      .card:hover {
        box-shadow: var(--shadow-md);
      }

      .search-box {
        margin-top: 2rem;
        background-color: var(--card-bg);
        border-radius: 0.75rem;
        padding: 1.5rem;
        box-shadow: var(--shadow);
      }

      .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        border: 1px solid transparent;
      }

      .btn-primary {
        background-color: var(--primary-color);
        color: white;
      }

      .btn-primary:hover {
        background-color: var(--primary-hover);
      }

      .btn-secondary {
        background-color: white;
        color: var(--primary-color);
        border: 1px solid var(--primary-color);
      }

      .btn-secondary:hover {
        background-color: #f5f3ff;
      }

      .btn-danger {
        background-color: var(--danger-color);
        color: white;
      }

      .btn-danger:hover {
        background-color: #dc2626;
      }

      .btn-small {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        margin-right: 0.5rem;
      }

      .status-badge {
        display: inline-block;
        padding: 0.25rem 0.5rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
      }

      .status-pending {
        background-color: #fef3c7;
        color: #92400e;
      }

      .status-accepted {
        background-color: #d1fae5;
        color: #065f46;
      }

      .status-declined {
        background-color: #fee2e2;
        color: #991b1b;
      }

      /* Form Styles */
      form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
      }

      label {
        display: block;
        font-weight: 500;
        margin-bottom: 0.25rem;
        color: var(--text-secondary);
      }

      input[type="text"],
      input[type="email"],
      input[type="password"],
      input[type="date"],
      input[type="time"],
      input[type="number"],
      select,
      textarea {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid var(--border-color);
        border-radius: 0.5rem;
        font-size: 0.875rem;
        transition: var(--transition);
      }

      input:focus,
      select:focus,
      textarea:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
      }

      .row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
      }

      /* Table Styles */
      .table-wrap {
        overflow-x: auto;
        border-radius: 0.5rem;
        border: 1px solid var(--border-color);
      }

      table {
        width: 100%;
        border-collapse: collapse;
      }

      th, td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid var(--border-color);
      }

      th {
        background-color: var(--light-bg);
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
      }

      tr:last-child td {
        border-bottom: none;
      }

      tr:hover {
        background-color: var(--light-bg);
      }

      /* Sections */
      .sections-container {
        display: flex;
        flex-direction: column;
        gap: 30px;
      }
      
      .section {
        background: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        padding: 20px;
      }
      
      .section h3 {
        margin-top: 0;
        padding-bottom: 10px;
        border-bottom: 1px solid #e5e7eb;
        color: #111827;
        font-size: 16px;
        font-weight: 600;
      }
      
      /* Search box */
      .search-box {
        margin-top: 20px;
      }
      
      .search-container {
        display: flex;
        gap: 10px;
      }
      
      #searchInput {
        flex: 1;
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        font-size: 14px;
      }
      
      /* Status badges */
      .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        text-transform: capitalize;
      }
      
      .status-pending {
        background-color: #fef3c7;
        color: #92400e;
      }
      
      .status-accepted {
        background-color: #d1fae5;
        color: #065f46;
      }
      
      .status-declined {
        background-color: #fee2e2;
        color: #991b1b;
      }
      
      /* Buttons */
      .btn-small {
        padding: 4px 8px;
        font-size: 12px;
      }
      
      .btn-danger {
        background-color: #dc3545;
        color: white;
      }
      
      .btn-success {
        background-color: #28a745;
        color: white;
      }
      
      /* Tables */
      .table-wrap {
        margin-bottom: 30px;
        overflow-x: auto;
      }
      
      table {
        width: 100%;
        border-collapse: collapse;
      }
      
      th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #e0e0e0;
      }
      
      th {
        font-weight: 600;
        color: #333;
        background-color: #f9fafb;
      }
      
      tr:hover {
        background-color: #f8f9fa;
      }
    </style>

    <script>
            
      function searchMeetings() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#meetingsTable tbody tr');
        
        rows.forEach(row => {
          const text = row.textContent.toLowerCase();
          row.style.display = text.includes(input) ? '' : 'none';
        });
      }
      
      function respondToRequest(meetingId, response) {
        fetch('update_meeting_status.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            id: meetingId,
            status: response
          })
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
            // Remove the row from the requests table
            const row = document.querySelector(`#requestsTable tr[data-id="${meetingId}"]`);
            if (row) row.remove();
                        
            if (response === 'accepted') {
              window.location.reload();
            }
            
            // Update the requests count
            const requestCount = document.querySelectorAll('#requestsTable tbody tr:not([style*="display: none"])').length - 1; // -1 for the "no requests" row
            const requestsTab = document.querySelector('.tab-btn[data-tab="requests-tab"]');
            if (requestsTab) {
              requestsTab.textContent = `Requests (${Math.max(0, requestCount)})`;
            }
          } 
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error: ' + (error.message || 'Failed to update meeting status'));
        });
      }
      
      function editMeeting(id) {
        
        window.location.href = `edit_meeting.php?id=${id}`;
      }
      
      function deleteMeeting(id) {
        if (confirm('delete this meeting?')) {
          fetch(`delete_meeting.php?id=${id}`, {
            method: 'POST'
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              const row = document.querySelector(`#meetingsTable tr[data-id="${id}"]`);
              if (row) row.remove();
            } else {
              alert('Failed to delete meeting: ' + (data.error || 'Unknown error'));
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the meeting');
          });
        }
      }
    </script>
      
    
  </body>
</html>
