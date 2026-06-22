<?php
// HR Manager - people & complaints focused
$user = current_user();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>HR Manager Dashboard | NGS Ops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">NGS Ops — HR Manager</a>
    <div class="navbar-nav">
        <a class="nav-link" href="?page=dashboard">Overview</a>
        <a class="nav-link" href="?page=complaints">Complaints</a>
        <a class="nav-link" href="?page=daily-logs">Incidents (Personnel)</a>
        <a class="nav-link" href="?page=manage-users">Manage Staff</a>
        <a class="nav-link text-danger" href="?page=logout">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2>HR Manager Dashboard</h2>
    <p class="text-muted">Focus: Guard behaviour complaints, personnel incidents, handover issues, and staff-related matters across all contracts.</p>
    
    <?php include __DIR__ . '/management.php'; ?>
    
    <div class="alert alert-secondary mt-3">
        <strong>HR Note:</strong> All complaints with categories like "Guard Behaviour", "Theft", or "Other" involving people are highlighted here for follow-up with operations.
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
