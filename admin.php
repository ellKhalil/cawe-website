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
    $image_url = $_POST['image_url'] ?? '';
    $event_date = $_POST['event_date'] ?? '';

    if (!empty($id)) {
        // Update existing event
        $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, image_url = ?, event_date = ? WHERE id = ?");
        $stmt->execute([$title, $description, $image_url, $event_date, $id]);
        header("Location: admin.php?msg=updated");
        exit;
    } else {
        // Create new event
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
  <link rel="stylesheet" href="css/style.css">
  <style>
    .admin-container {
      max-width: 1000px;
      margin: 3rem auto;
      padding: 0 2rem;
    }
    .admin-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid var(--border-color);
    }
    .admin-card {
      background: var(--bg-white);
      padding: 2rem;
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-md);
      margin-bottom: 2rem;
    }
    .form-group {
      margin-bottom: 1rem;
    }
    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
    }
    .form-group input, .form-group textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      font-family: inherit;
    }
    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }
    .table-responsive {
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
    }
    th, td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid var(--border-color);
    }
    th {
      background-color: var(--bg-light);
      color: var(--text-dark);
    }
    .action-links a {
      margin-right: 0.5rem;
      font-weight: 600;
      text-decoration: none;
    }
    .text-danger { color: #dc3545; }
    .text-primary { color: var(--primary-teal); }
    .alert {
      padding: 1rem;
      background: #d4edda;
      color: #155724;
      border-radius: var(--radius-md);
      margin-bottom: 1.5rem;
    }
  </style>
</head>
<body style="background-color: var(--bg-light);">

  <div class="admin-container">
    <div class="admin-header">
      <h2><img src="images/emblem.png" alt="CAWE Logo" style="width: 40px; vertical-align: middle; margin-right: 10px;"> Admin Dashboard</h2>
      <div>
        <a href="events.php" class="btn btn-secondary" style="padding: 0.5rem 1rem; margin-right: 1rem;">View Site</a>
        <a href="admin.php?action=logout" class="btn btn-primary" style="padding: 0.5rem 1rem; background-color: #dc3545;">Logout</a>
      </div>
    </div>

    <?php if (isset($_GET['msg'])): ?>
      <div class="alert">
        <?php 
          if ($_GET['msg'] === 'created') echo "Event created successfully!";
          if ($_GET['msg'] === 'updated') echo "Event updated successfully!";
          if ($_GET['msg'] === 'deleted') echo "Event deleted successfully!";
        ?>
      </div>
    <?php endif; ?>

    <!-- Add/Edit Event Form -->
    <div class="admin-card">
      <h3><?php echo $edit_event ? 'Edit Event' : 'Add New Event'; ?></h3>
      <form method="POST" action="admin.php">
        <input type="hidden" name="event_id" value="<?php echo $edit_event ? $edit_event->id : ''; ?>">
        
        <div class="grid-2" style="gap: 1.5rem;">
          <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" required value="<?php echo $edit_event ? htmlspecialchars($edit_event->title) : ''; ?>">
          </div>
          <div class="form-group">
            <label>Date</label>
            <input type="date" name="event_date" required value="<?php echo $edit_event ? htmlspecialchars($edit_event->event_date) : ''; ?>">
          </div>
        </div>

        <div class="form-group">
          <label>Image URL (e.g. images/gallery-beeday-radio.jpg)</label>
          <input type="text" name="image_url" required value="<?php echo $edit_event ? htmlspecialchars($edit_event->image_url) : 'images/'; ?>">
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea name="description" required><?php echo $edit_event ? htmlspecialchars($edit_event->description) : ''; ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary"><?php echo $edit_event ? 'Update Event' : 'Save Event'; ?></button>
        <?php if ($edit_event): ?>
          <a href="admin.php" class="btn btn-secondary" style="margin-left: 1rem;">Cancel</a>
        <?php endif; ?>
      </form>
    </div>

    <!-- Events List -->
    <div class="admin-card">
      <h3>Manage Events</h3>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Date</th>
              <th>Image</th>
              <th>Title</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($events as $event): ?>
              <tr>
                <td><?php echo htmlspecialchars($event->event_date); ?></td>
                <td><img src="<?php echo htmlspecialchars($event->image_url); ?>" alt="Thumbnail" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;"></td>
                <td><?php echo htmlspecialchars($event->title); ?></td>
                <td class="action-links">
                  <a href="admin.php?action=edit&id=<?php echo $event->id; ?>" class="text-primary">Edit</a>
                  <a href="admin.php?action=delete&id=<?php echo $event->id; ?>" class="text-danger" onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($events)): ?>
              <tr>
                <td colspan="4" style="text-align: center; color: var(--text-muted);">No events found. Create one above!</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

</body>
</html>
