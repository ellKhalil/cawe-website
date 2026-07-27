<?php
session_start();
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Handle Delete Event
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: admin.php?msg=deleted");
    exit;
}

// Handle Create/Update Event Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['event_id'] ?? '';
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    
    // Default to the old image if editing
    $image_url = $_POST['existing_image_url'] ?? '';

    // Handle File Upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $file_size = $_FILES['image_file']['size'];
        
        // Check size limit (100KB = 102400 bytes)
        if ($file_size > 102400) {
            header("Location: admin.php?error=size" . (!empty($id) ? "&action=edit&id=$id" : ""));
            exit;
        }

        $upload_dir = 'images/';
        // Ensure images directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.-]/", "_", basename($_FILES['image_file']['name']));
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
            $image_url = $target_file; // Update the image URL to the newly uploaded file
        }
    }

    if (!empty($id)) {
        $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, image_url = ?, event_date = ? WHERE id = ?");
        $stmt->execute([$title, $description, $image_url, $event_date, $id]);
        header("Location: admin.php?msg=updated");
        exit;
    } else {
        $stmt = $pdo->prepare("INSERT INTO events (title, description, image_url, event_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $image_url, $event_date]);
        header("Location: admin.php?msg=created");
        exit;
    }
}

// Fetch all events for the list
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC, created_at DESC");
$events = $stmt->fetchAll();

// Check if we are editing
$edit_event = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $edit_event = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - CAWE</title>
  <link rel="icon" type="image/png" href="images/emblem.png">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0f766e;
      --primary-hover: #0d9488;
      --bg-base: #f8fafc;
      --surface: #ffffff;
      --text: #0f172a;
      --text-muted: #64748b;
      --border: #e2e8f0;
      --danger: #ef4444;
      --danger-hover: #dc2626;
      --success-bg: #dcfce7;
      --success-text: #166534;
      --error-bg: #fee2e2;
      --error-text: #991b1b;
    }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: var(--bg-base);
      color: var(--text);
      line-height: 1.6;
    }
    /* Dashboard Header */
    .top-nav {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }
    .nav-brand {
      display: flex;
      align-items: center;
      gap: 1rem;
      font-weight: 700;
      font-size: 1.25rem;
      color: var(--primary);
    }
    .nav-brand img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
    }
    .nav-actions {
      display: flex;
      gap: 1rem;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.6rem 1.25rem;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.2s ease;
      border: none;
      font-family: 'Inter', sans-serif;
    }
    .btn-outline {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--text);
    }
    .btn-outline:hover {
      background: #f1f5f9;
      border-color: #cbd5e1;
    }
    .btn-danger {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }
    .btn-danger:hover {
      background: var(--danger);
      color: white;
    }
    .btn-primary {
      background: var(--primary);
      color: white;
      box-shadow: 0 2px 4px rgba(15, 118, 110, 0.3);
    }
    .btn-primary:hover {
      background: var(--primary-hover);
      transform: translateY(-1px);
      box-shadow: 0 4px 6px rgba(15, 118, 110, 0.4);
    }
    
    /* Layout */
    .dashboard-container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 2rem;
      display: grid;
      grid-template-columns: 1fr;
      gap: 2rem;
    }
    @media (min-width: 1024px) {
      .dashboard-container {
        grid-template-columns: 350px 1fr;
        align-items: start;
      }
    }
    
    /* Cards */
    .card {
      background: var(--surface);
      border-radius: 16px;
      box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05), 0 4px 6px -4px rgba(0,0,0,0.05);
      border: 1px solid var(--border);
      overflow: hidden;
    }
    .card-header {
      padding: 1.5rem;
      border-bottom: 1px solid var(--border);
      background: #fafafa;
    }
    .card-header h3 {
      margin: 0;
      font-size: 1.125rem;
      color: var(--text);
    }
    .card-body {
      padding: 1.5rem;
    }
    
    /* Form */
    .form-group {
      margin-bottom: 1.25rem;
    }
    .form-group label {
      display: block;
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--text);
      margin-bottom: 0.5rem;
    }
    .form-control {
      width: 100%;
      box-sizing: border-box;
      padding: 0.75rem 1rem;
      font-family: 'Inter', sans-serif;
      font-size: 0.875rem;
      color: var(--text);
      background: #f8fafc;
      border: 1px solid var(--border);
      border-radius: 8px;
      transition: all 0.2s ease;
      outline: none;
    }
    .form-control[type="file"] {
      padding: 0.6rem 1rem;
      background: #ffffff;
      cursor: pointer;
    }
    .form-control:focus {
      background: #fff;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
    }
    textarea.form-control {
      min-height: 120px;
      resize: vertical;
    }
    
    /* Alert */
    .alert {
      background: var(--success-bg);
      color: var(--success-text);
      padding: 1rem 1.5rem;
      border-radius: 8px;
      margin-bottom: 2rem;
      font-weight: 500;
      font-size: 0.875rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      border: 1px solid rgba(22, 101, 52, 0.2);
    }
    .alert-error {
      background: var(--error-bg);
      color: var(--error-text);
      border-color: rgba(153, 27, 27, 0.2);
    }
    
    /* Table */
    .table-container {
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
    }
    th {
      background: #f8fafc;
      font-weight: 600;
      color: var(--text-muted);
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 0.05em;
      padding: 1rem 1.5rem;
      text-align: left;
      border-bottom: 1px solid var(--border);
    }
    td {
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid var(--border);
      vertical-align: middle;
      font-size: 0.875rem;
    }
    tr:last-child td {
      border-bottom: none;
    }
    tr:hover td {
      background: #f8fafc;
    }
    .event-thumb {
      width: 60px;
      height: 60px;
      border-radius: 8px;
      object-fit: cover;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .event-title {
      font-weight: 600;
      color: var(--text);
      margin-bottom: 0.25rem;
    }
    .event-date {
      color: var(--text-muted);
      font-size: 0.75rem;
    }
    .action-links {
      display: flex;
      gap: 0.75rem;
    }
    .action-link {
      text-decoration: none;
      font-weight: 500;
      font-size: 0.875rem;
      padding: 0.35rem 0.75rem;
      border-radius: 6px;
      transition: all 0.2s ease;
    }
    .action-edit {
      color: var(--primary);
      background: rgba(15, 118, 110, 0.1);
    }
    .action-edit:hover {
      background: var(--primary);
      color: white;
    }
    .action-delete {
      color: var(--danger);
      background: rgba(239, 68, 68, 0.1);
    }
    .action-delete:hover {
      background: var(--danger);
      color: white;
    }
    .help-text {
      display: block;
      margin-top: 0.4rem;
      font-size: 0.75rem;
      color: var(--text-muted);
    }
  </style>
</head>
<body>

  <nav class="top-nav">
    <div class="nav-brand">
      <img src="images/emblem.png" alt="CAWE Logo">
      CAWE Admin
    </div>
    <div class="nav-actions">
      <a href="events.php" class="btn btn-outline" target="_blank">View Website</a>
      <a href="admin.php?action=logout" class="btn btn-danger">Sign Out</a>
    </div>
  </nav>

  <div class="dashboard-container">
    
    <!-- Left Column: Form -->
    <div class="form-column">
      <?php if (isset($_GET['msg']) || isset($_GET['error'])): ?>
        <div class="alert <?php echo isset($_GET['error']) ? 'alert-error' : ''; ?>">
          <?php if (isset($_GET['error'])): ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
            <?php if ($_GET['error'] === 'size') echo "Error: The image is too large! Please upload a picture under 100KB."; ?>
          <?php else: ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            <?php 
              if ($_GET['msg'] === 'created') echo "New event published successfully!";
              if ($_GET['msg'] === 'updated') echo "Event changes saved!";
              if ($_GET['msg'] === 'deleted') echo "Event removed from the database.";
            ?>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header">
          <h3><?php echo $edit_event ? 'Edit Event' : 'Create New Event'; ?></h3>
        </div>
        <div class="card-body">
          <!-- Added enctype for file uploads -->
          <form method="POST" action="admin.php" enctype="multipart/form-data">
            <input type="hidden" name="event_id" value="<?php echo $edit_event ? $edit_event->id : ''; ?>">
            <input type="hidden" name="existing_image_url" value="<?php echo $edit_event ? htmlspecialchars($edit_event->image_url) : ''; ?>">
            
            <div class="form-group">
              <label>Event Title</label>
              <input type="text" name="title" class="form-control" required value="<?php echo $edit_event ? htmlspecialchars($edit_event->title) : ''; ?>" placeholder="e.g. World Wetlands Day">
            </div>
            
            <div class="form-group">
              <label>Event Date</label>
              <input type="date" name="event_date" class="form-control" required value="<?php echo $edit_event ? htmlspecialchars($edit_event->event_date) : ''; ?>">
            </div>

            <div class="form-group">
              <label>Event Image Upload</label>
              <?php if ($edit_event && $edit_event->image_url): ?>
                <div style="margin-bottom: 0.75rem;">
                  <img src="<?php echo htmlspecialchars($edit_event->image_url); ?>" alt="Current Image" style="height: 60px; border-radius: 8px; border: 1px solid var(--border);">
                  <span class="help-text">Leave this field empty to keep the current image.</span>
                </div>
              <?php endif; ?>
              <input type="file" name="image_file" class="form-control" accept="image/*" <?php echo $edit_event ? '' : 'required'; ?>>
              <span class="help-text" style="color: var(--danger); font-weight: 500;">Maximum file size: 100KB</span>
            </div>

            <div class="form-group">
              <label>Event Description</label>
              <textarea name="description" class="form-control" required placeholder="Write a brief summary of the event..."><?php echo $edit_event ? htmlspecialchars($edit_event->description) : ''; ?></textarea>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
              <button type="submit" class="btn btn-primary" style="flex: 1;"><?php echo $edit_event ? 'Save Changes' : 'Publish Event'; ?></button>
              <?php if ($edit_event): ?>
                <a href="admin.php" class="btn btn-outline">Cancel</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Right Column: Events List -->
    <div class="list-column">
      <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
          <h3>Published Events</h3>
          <span style="background: #f1f5f9; padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600; color: var(--text-muted);"><?php echo count($events); ?> Total</span>
        </div>
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>Event</th>
                <th style="text-align: right;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($events as $event): ?>
                <tr>
                  <td>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                      <img src="<?php echo htmlspecialchars($event->image_url); ?>" alt="Thumbnail" class="event-thumb">
                      <div>
                        <div class="event-title"><?php echo htmlspecialchars($event->title); ?></div>
                        <div class="event-date">
                          <svg style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px; margin-right: 2px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                          </svg>
                          <?php echo htmlspecialchars(date('M j, Y', strtotime($event->event_date))); ?>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="action-links" style="justify-content: flex-end;">
                      <a href="admin.php?action=edit&id=<?php echo $event->id; ?>" class="action-link action-edit">Edit</a>
                      <a href="admin.php?action=delete&id=<?php echo $event->id; ?>" class="action-link action-delete" onclick="return confirm('Delete this event forever? This cannot be undone.');">Delete</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($events)): ?>
                <tr>
                  <td colspan="2" style="text-align: center; color: var(--text-muted); padding: 3rem;">
                    <svg style="width: 48px; height: 48px; margin: 0 auto 1rem; color: #cbd5e1;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    No events found. Start by creating one!
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
