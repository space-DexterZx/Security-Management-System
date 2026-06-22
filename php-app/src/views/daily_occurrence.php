<?php
$user = current_user();
$site_id = $current_site_id;
$msg = '';

// Handle new log submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_occurrence') {
    $log_date = $_POST['log_date'];
    $shift = $_POST['shift'];
    $weather = trim($_POST['weather'] ?? '');
    $observations = trim($_POST['observations'] ?? '');
    $has_incident = !empty($_POST['has_incident']) ? 1 : 0;
    $incident_summary = $has_incident ? trim($_POST['incident_summary'] ?? '') : null;

    if ($observations === '') {
        $msg = '<div class="alert alert-danger">Observations are required.</div>';
    } else {
        $stmt = $pdo->prepare("INSERT INTO daily_occurrence_logs 
            (site_id, officer_user_id, log_date, shift, weather, observations, has_incident, incident_summary, signed_off) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)");
        $stmt->execute([$site_id, $user['id'], $log_date, $shift, $weather, $observations, $has_incident, $incident_summary]);
        $log_id = $pdo->lastInsertId();

        // Handle photo upload (simple)
        if (!empty($_FILES['attachment']['name'])) {
            $uploads_dir = __DIR__ . '/../../uploads/daily_occurrence';
            if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0777, true);

            $tmp = $_FILES['attachment']['tmp_name'];
            $orig = basename($_FILES['attachment']['name']);
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            $safe_name = date('Ymd_His') . '_' . preg_replace('/[^a-z0-9\.\-]/i', '_', $orig);
            $dest = $uploads_dir . '/' . $safe_name;

            $allowed = ['jpg','jpeg','png','gif','pdf'];
            if (in_array($ext, $allowed) && move_uploaded_file($tmp, $dest)) {
                $rel_path = 'daily_occurrence/' . $safe_name;
                $pdo->prepare("INSERT INTO attachments (related_type, related_id, original_filename, stored_filename, mime_type, file_size, file_path, uploaded_by_user_id)
                    VALUES ('daily_occurrence', ?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$log_id, $orig, $safe_name, $_FILES['attachment']['type'], $_FILES['attachment']['size'], $rel_path, $user['id']]);
            }
        }

        $msg = '<div class="alert alert-success">Daily occurrence logged successfully.</div>';
    }
}

// Fetch logs — global for management, site-specific otherwise
if (is_management() && empty($site_id)) {
    $logs_stmt = $pdo->query("
        SELECT d.*, u.full_name as officer, s.name as site_name
        FROM daily_occurrence_logs d
        JOIN users u ON u.id = d.officer_user_id
        JOIN sites s ON s.id = d.site_id
        ORDER BY d.log_date DESC, d.created_at DESC LIMIT 25
    ");
    $logs = $logs_stmt->fetchAll();
} else {
    $logs_stmt = $pdo->prepare("
        SELECT d.*, u.full_name as officer
        FROM daily_occurrence_logs d
        JOIN users u ON u.id = d.officer_user_id
        WHERE d.site_id = ? 
        ORDER BY d.log_date DESC, d.created_at DESC LIMIT 25
    ");
    $logs_stmt->execute([$site_id]);
    $logs = $logs_stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Occurrence Logs | NGS Ops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">NGS Security Ops</a>
    <div class="navbar-nav">
        <a class="nav-link" href="?page=dashboard">Dashboard</a>
        <a class="nav-link active" href="?page=daily-logs">Daily Occurrence</a>
        <a class="nav-link" href="?page=mail-parcel">Mail / Parcel</a>
        <a class="nav-link" href="?page=complaints">Complaints</a>
        <?php if (is_management()): ?>
            <a class="nav-link" href="?page=manage-users">Manage Users</a>
        <?php endif; ?>
        <a class="nav-link text-danger" href="?page=logout">Logout</a>
    </div>
    <div class="ms-auto text-white small">
        <?= htmlspecialchars($user['full_name']) ?> — 
        <select onchange="window.location='?page=daily-logs&switch_site='+this.value" class="form-select form-select-sm d-inline w-auto">
            <?php foreach ($allowed_sites as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $s['id']==$site_id ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Daily Occurrence Register</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#newLogModal">+ New Log Entry</button>
    </div>

    <?= $msg ?>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <?php if (is_management() && empty($site_id)): ?><th>Site</th><?php endif; ?>
                        <th>Date / Shift</th>
                        <th>Officer</th>
                        <th>Weather</th>
                        <th>Observations</th>
                        <th>Incident</th>
                        <th>Signed</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <?php if (is_management() && empty($site_id)): ?><td><?= htmlspecialchars($log['site_name'] ?? '') ?></td><?php endif; ?>
                        <td><?= $log['log_date'] ?><br><small class="text-muted"><?= $log['shift'] ?></small></td>
                        <td><?= htmlspecialchars($log['officer']) ?></td>
                        <td><?= htmlspecialchars($log['weather'] ?? '-') ?></td>
                        <td style="max-width:420px; white-space:pre-wrap"><?= nl2br(htmlspecialchars(mb_substr($log['observations'],0,220))) ?>...</td>
                        <td>
                            <?php if ($log['has_incident']): ?>
                                <span class="badge bg-danger">INCIDENT</span><br>
                                <small><?= htmlspecialchars($log['incident_summary']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= $log['signed_off'] ? '✓' : '' ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($logs)): ?><tr><td colspan="6" class="text-muted p-3">No records yet.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- New Log Modal -->
<div class="modal fade" id="newLogModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="create_occurrence">
        <div class="modal-header">
            <h5 class="modal-title">New Daily Occurrence Entry</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Date</label>
                    <input type="date" name="log_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Shift</label>
                    <select name="shift" class="form-select" required>
                        <option value="morning">Morning</option>
                        <option value="day" selected>Day</option>
                        <option value="evening">Evening</option>
                        <option value="night">Night</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Weather</label>
                    <input type="text" name="weather" class="form-control" placeholder="Sunny / Rainy">
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label">Observations / Events during shift</label>
                <textarea name="observations" class="form-control" rows="6" required placeholder="Record all activities, observations, visitors, unusual behavior..."></textarea>
            </div>

            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" name="has_incident" id="has_incident" value="1">
                <label class="form-check-label" for="has_incident">Flag as incident / noteworthy event</label>
            </div>
            <div class="mt-2">
                <input type="text" name="incident_summary" class="form-control" placeholder="Brief incident summary (if flagged)">
            </div>

            <div class="mt-3">
                <label class="form-label">Attach Photo or Document (optional)</label>
                <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.gif,.pdf">
                <div class="form-text">Photos of incidents, gate events, etc. will be linked to this log.</div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Log Entry</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
