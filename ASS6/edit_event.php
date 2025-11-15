<?php
require_once 'db.php';
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

// If GET with id -> show edit form
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $event = null;
    if ($id) {
        $stmt = $mysqli->prepare('SELECT id, title, DATE_FORMAT(event_date, "%Y-%m-%d") AS event_date, location, description FROM events WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $event = $res->fetch_assoc();
    }
    ?>
    <!doctype html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <title><?= $event ? 'Edit' : 'Add' ?> Event</title>
      <style>
        body{font-family:Segoe UI,Arial,sans-serif;background:#f6f8fb;padding:30px}
        .box{max-width:640px;background:#fff;padding:14px;border-radius:6px}
        label{display:block;margin-top:10px}
        input,textarea{width:100%;padding:8px;margin-top:6px}
        .btn{padding:8px 12px;background:#0078d4;color:#fff;border:none;border-radius:6px}
      </style>
    </head>
    <body>
      <div class="box">
        <h2><?= $event ? 'Edit Event' : 'Add Event' ?></h2>
        <form method="post" action="edit_event.php">
          <?php if ($event): ?><input type="hidden" name="id" value="<?=htmlspecialchars($event['id'])?>"><?php endif; ?>
          <label>Title
            <input type="text" name="title" required value="<?=htmlspecialchars($event['title'] ?? '')?>">
          </label>
          <label>Date
            <input type="date" name="event_date" required value="<?=htmlspecialchars($event['event_date'] ?? '')?>">
          </label>
          <label>Location
            <input type="text" name="location" value="<?=htmlspecialchars($event['location'] ?? '')?>">
          </label>
          <label>Description
            <textarea name="description"><?=htmlspecialchars($event['description'] ?? '')?></textarea>
          </label>
          <div style="margin-top:12px"><button class="btn" type="submit"><?= $event ? 'Save' : 'Create' ?></button> <a href="dashboard.php">Cancel</a></div>
        </form>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// POST -> create or update
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$title = trim($_POST['title'] ?? '');
$date = $_POST['event_date'] ?? '';
$location = $_POST['location'] ?? '';
$description = $_POST['description'] ?? '';

if (!$title || !$date) {
    // minimal validation
    header('Location: dashboard.php'); exit;
}

if ($id) {
    $stmt = $mysqli->prepare('UPDATE events SET title = ?, event_date = ?, location = ?, description = ? WHERE id = ?');
    $stmt->bind_param('ssssi', $title, $date, $location, $description, $id);
    $stmt->execute();
} else {
    $stmt = $mysqli->prepare('INSERT INTO events (title, event_date, location, description) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $title, $date, $location, $description);
    $stmt->execute();
}
header('Location: dashboard.php'); exit;
?>