<?php
// Dashboard - recent activity + quick actions
$user = current_user();
$site_id = $current_site_id ?? 0;

// Recent daily occurrences
$recent_occ = $pdo->prepare("
    SELECT d.*, s.name as site_name, u.full_name as officer_name
    FROM daily_occurrence_logs d
    JOIN sites s ON s.id = d.site_id
    JOIN users u ON u.id = d.officer_user_id
    WHERE d.site_id = ?
    ORDER BY d.log_date DESC, d.created_at DESC LIMIT 8
");
$recent_occ->execute([$site_id]);
$occurrences = $recent_occ->fetchAll();

// Recent mail/parcel
$recent_mp = $pdo->prepare("
    SELECT m.*, s.name as site_name
    FROM mail_parcel_logs m
    JOIN sites s ON s.id = m.site_id
    WHERE m.site_id = ?
    ORDER BY m.log_datetime DESC LIMIT 6
");
$recent_mp->execute([$site_id]);
$mailparcels = $recent_mp->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | NextGen Shield Ops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">NGS Security Ops</a>
    <div class="navbar-nav">
        <a class="nav-link" href="?page=dashboard">Dashboard</a>
        <a class="nav-link" href="?page=daily-logs">Daily Occurrence</a>
        <a class="nav-link" href="?page=mail-parcel">Mail / Parcel</a>
        <a class="nav-link" href="?page=complaints">Complaints</a>
        <?php if (is_management()): ?>
            <a class="nav-link" href="?page=manage-users">Manage Users</a>
        <?php endif; ?>
        <a class="nav-link text-danger" href="?page=logout">Logout</a>
    </div>
    <div class="ms-auto text-white small">
        <?= htmlspecialchars($user['full_name']) ?> (<?= $user['role'] ?>)
        &nbsp;|&nbsp; Site:
        <select onchange="window.location='?switch_site='+this.value" class="form-select form-select-sm d-inline w-auto">
            <?php foreach ($allowed_sites as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $s['id']==$site_id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Dashboard</h2>
        <div>
            <a href="?page=add-occurrence" class="btn btn-success">+ New Daily Log</a>
            <a href="?page=mail-parcel" class="btn btn-outline-primary">+ Mail/Parcel Entry</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card mb-4">
                <div class="card-header">Recent Daily Occurrence Logs</div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Date/Shift</th><th>Officer</th><th>Notes (preview)</th><th>Incident</th></tr></thead>
                        <tbody>
                        <?php foreach ($occurrences as $o): ?>
                            <tr>
                                <td><?= $o['log_date'] ?> <span class="badge bg-secondary"><?= $o['shift'] ?></span></td>
                                <td><?= htmlspecialchars($o['officer_name']) ?></td>
                                <td><?= htmlspecialchars(mb_substr($o['observations'], 0, 80)) ?>...</td>
                                <td><?= $o['has_incident'] ? '<span class="badge bg-danger">Yes</span>' : '' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($occurrences)): ?>
                            <tr><td colspan="4" class="text-muted">No logs yet for this site.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-header">Recent Mail &amp; Parcels</div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Type</th><th>Sender/Recipient</th><th>Time</th></tr></thead>
                        <tbody>
                        <?php foreach ($mailparcels as $m): ?>
                            <tr>
                                <td><span class="badge bg-info"><?= strtoupper($m['log_type']) ?></span> <?= $m['direction'] ?></td>
                                <td><?= htmlspecialchars($m['sender_recipient']) ?></td>
                                <td><?= date('M d H:i', strtotime($m['log_datetime'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="alert alert-light small">
                <strong>MVP Status:</strong> Digitizing Daily Occurrence + Mail/Parcel registers.<br>
                Java services for reports &amp; PDFs will be added next.
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
