<?php
// Deputy Manager - strong operational focus
$user = current_user();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Deputy Manager Dashboard | NGS Ops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">NGS Ops — Deputy Manager</a>
    <div class="navbar-nav">
        <a class="nav-link" href="?page=dashboard">Overview</a>
        <a class="nav-link" href="?page=daily-logs">Daily Logs</a>
        <a class="nav-link" href="?page=complaints">Complaints</a>
        <a class="nav-link" href="?page=manage-users">Team</a>
        <a class="nav-link text-danger" href="?page=logout">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2>Deputy Manager — Operations Dashboard</h2>
    <p class="lead">Real-time view of all sites. Focus on incidents, shift compliance and operational issues.</p>
    <?php 
    // Embed the core management content
    $GLOBALS['is_deputy'] = true;
    include __DIR__ . '/management.php'; 
    ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
