<?php
// Unified full-visibility dashboard for all management roles
$user = current_user();
$role_title = ucwords(str_replace('_', ' ', $user['role']));

// Get global stats
$total_sites = $pdo->query("SELECT COUNT(*) FROM sites WHERE status='active'")->fetchColumn();
$open_complaints = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status IN ('open','investigating')")->fetchColumn();
$incident_count = $pdo->query("SELECT COUNT(*) FROM daily_occurrence_logs WHERE has_incident=1 AND log_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();
$total_logs_month = $pdo->query("SELECT COUNT(*) FROM daily_occurrence_logs WHERE log_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();

// Recent incidents (flagged daily logs)
$recent_incidents = $pdo->query("
    SELECT d.*, s.name as site_name, u.full_name as officer
    FROM daily_occurrence_logs d
    JOIN sites s ON s.id = d.site_id
    JOIN users u ON u.id = d.officer_user_id
    WHERE d.has_incident = 1
    ORDER BY d.log_date DESC, d.created_at DESC LIMIT 8
")->fetchAll();

// Recent complaints
$recent_complaints = $pdo->query("
    SELECT c.*, s.name as site_name 
    FROM complaints c 
    JOIN sites s ON s.id = c.site_id 
    WHERE c.status IN ('open','investigating') 
    ORDER BY c.complaint_date DESC LIMIT 6
")->fetchAll();

// Recent activity from all sites
$recent_logs = $pdo->query("
    SELECT d.*, s.name as site_name, u.full_name as officer
    FROM daily_occurrence_logs d
    JOIN sites s ON s.id = d.site_id
    JOIN users u ON u.id = d.officer_user_id
    ORDER BY d.log_date DESC, d.created_at DESC LIMIT 6
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $role_title ?> Dashboard | NGS Security Ops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">NGS Security Ops — Management</a>
    <div class="navbar-nav">
        <a class="nav-link active" href="?page=dashboard">Overview</a>
        <a class="nav-link" href="?page=daily-logs">All Daily Logs</a>
        <a class="nav-link" href="?page=complaints">Complaints</a>
        <a class="nav-link" href="?page=mail-parcel">Mail/Parcel</a>
        <a class="nav-link" href="?page=manage-users">Manage Users</a>
        <a class="nav-link text-danger" href="?page=logout">Logout</a>
    </div>
    <div class="ms-auto text-white">
        <strong><?= htmlspecialchars($user['full_name']) ?></strong> (<?= $role_title ?>)
        &nbsp; <a href="?page=dashboard&all_sites=1" class="btn btn-sm btn-outline-light">View All Sites</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><?= $role_title ?> Dashboard</h2>
            <p class="text-muted mb-0">Full visibility across all client sites, incidents, and complaints.</p>
        </div>
        <div>
            <a href="?page=complaints" class="btn btn-warning">Log Complaint</a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h3><?= $total_sites ?></h3>
                    <div class="text-muted">Active Sites</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-danger">
                <div class="card-body">
                    <h3><?= $open_complaints ?></h3>
                    <div class="text-muted">Open / Investigating Complaints</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-warning">
                <div class="card-body">
                    <h3><?= $incident_count ?></h3>
                    <div class="text-muted">Incidents (Last 30 days)</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h3><?= $total_logs_month ?></h3>
                    <div class="text-muted">Daily Logs (Last 30 days)</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Incidents -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between">
                    <span>Recent Incidents (Flagged)</span>
                    <a href="?page=daily-logs" class="small">View all logs →</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Date</th><th>Site</th><th>Summary</th><th>Officer</th></tr></thead>
                        <tbody>
                        <?php foreach ($recent_incidents as $inc): ?>
                            <tr>
                                <td><?= $inc['log_date'] ?></td>
                                <td><?= htmlspecialchars($inc['site_name']) ?></td>
                                <td><span class="text-danger"><?= htmlspecialchars($inc['incident_summary']) ?></span></td>
                                <td><?= htmlspecialchars($inc['officer']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_incidents)): ?><tr><td colspan="4" class="text-muted">No recent incidents.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Open Complaints -->
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">Open Complaints (All Sites)</div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Date</th><th>Site</th><th>Complainant</th><th>Category</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php foreach ($recent_complaints as $comp): ?>
                            <tr>
                                <td><?= $comp['complaint_date'] ?></td>
                                <td><?= htmlspecialchars($comp['site_name']) ?></td>
                                <td><?= htmlspecialchars($comp['complainant_name']) ?></td>
                                <td><?= htmlspecialchars($comp['category'] ?? '-') ?></td>
                                <td><span class="badge bg-danger"><?= ucfirst($comp['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_complaints)): ?><tr><td colspan="5" class="text-muted">No open complaints.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Latest Activity Across All Sites</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead><tr><th>Date</th><th>Site</th><th>Officer</th><th>Shift</th><th>Preview</th><th>Incident?</th></tr></thead>
                <tbody>
                <?php foreach ($recent_logs as $log): ?>
                    <tr>
                        <td><?= $log['log_date'] ?></td>
                        <td><?= htmlspecialchars($log['site_name']) ?></td>
                        <td><?= htmlspecialchars($log['officer']) ?></td>
                        <td><?= $log['shift'] ?></td>
                        <td><?= htmlspecialchars(mb_substr($log['observations'], 0, 90)) ?>...</td>
                        <td><?= $log['has_incident'] ? '<span class="badge bg-danger">Yes</span>' : '' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 alert alert-info small">
        As <?= $role_title ?>, you have complete access to incidents, complaints, daily occurrence logs, mail/parcel, and all sites. 
        Use the navigation to drill down. You can also add new management team members.
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
