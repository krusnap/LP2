<?php
require_once 'db.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
  header('Location: login.php'); exit;
}
// Fetch events
$res = $mysqli->query("SELECT id, title, DATE_FORMAT(event_date,'%Y-%m-%d') AS event_date, location FROM events ORDER BY event_date ASC");
$events = [];
while ($r = $res->fetch_assoc()) $events[] = $r;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard - Events</title>
<style>
body{font-family:Segoe UI,Arial,Helvetica,sans-serif;background:#f4f6f8;margin:0}
.topbar{background:#fff;padding:12px 18px;border-bottom:1px solid #e6e9ee;display:flex;justify-content:space-between;align-items:center}
.container{display:flex}
.main{flex:1;padding:18px}
.table{width:100%;border-collapse:collapse;background:#fff}
.table th,.table td{padding:10px;border-bottom:1px solid #eef2f6;text-align:left}
.form-inline input, .form-inline textarea{width:100%;padding:8px;margin-top:6px}
.btn{padding:8px 12px;border-radius:6px;border:none;background:#0078d4;color:#fff}
.btn.danger{background:#e5484d}
.card{background:#fff;padding:12px;border-radius:6px}
</style>
</head>
<body>
<header class="topbar">
  <h1>Events Admin</h1>
  <div><a href="logout.php" class="btn">Logout</a></div>
</header>
<div class="container">
  <main class="main">
    <section class="card">
      <h2>Events</h2>
      <table class="table">
        <thead><tr><th>ID</th><th>Title</th><th>Date</th><th>Location</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($events as $e): ?>
          <tr>
            <td><?=htmlspecialchars($e['id'])?></td>
            <td><?=htmlspecialchars($e['title'])?></td>
            <td><?=htmlspecialchars($e['event_date'])?></td>
            <td><?=htmlspecialchars($e['location'])?></td>
            <td>
              <a href="edit_event.php?id=<?=urlencode($e['id'])?>">Edit</a>
              <form method="post" action="delete_event.php" style="display:inline;margin-left:8px" onsubmit="return confirm('Delete this event?');">
                <input type="hidden" name="id" value="<?=htmlspecialchars($e['id'])?>">
                <button type="submit" class="btn danger">Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

    <section class="card" style="margin-top:14px">
      <h3>Add Event</h3>
      <form method="post" action="edit_event.php" class="form-inline">
        <label>Title<input type="text" name="title" required></label>
        <label>Date<input type="date" name="event_date" required></label>
        <label>Location<input type="text" name="location"></label>
        <label>Description<textarea name="description"></textarea></label>
        <div style="margin-top:8px"><button class="btn" type="submit">Create Event</button></div>
      </form>
    </section>
  </main>
</div>
</body>
</html>