<?php
$user = current_user();
$site_id = $current_site_id;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_mp') {
    $log_type = $_POST['log_type'];
    $direction = $_POST['direction'];
    $log_datetime = $_POST['log_datetime'];
    $sender = trim($_POST['sender_recipient']);
    $phone = trim($_POST['contact_phone'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $tracking = trim($_POST['tracking_number'] ?? '');
    $security = trim($_POST['security_check'] ?? '');
    $disposition = trim($_POST['disposition'] ?? 'Delivered');

    // Simple serial generation for demo (monthly)
    $year_month = date('Y-m', strtotime($log_datetime));
    $serial_stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM mail_parcel_logs WHERE site_id = ? AND DATE_FORMAT(log_datetime, '%Y-%m') = ?");
    $serial_stmt->execute([$site_id, $year_month]);
    $cnt = $serial_stmt->fetchColumn() + 1;
    $serial = $year_month . '-' . str_pad($cnt, 4, '0', STR_PAD_LEFT);

    $pdo->prepare("INSERT INTO mail_parcel_logs 
        (site_id, logged_by_user_id, log_type, direction, serial_number, log_datetime, sender_recipient, contact_phone, description, tracking_number, security_check, disposition)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
        ->execute([$site_id, $user['id'], $log_type, $direction, $serial, $log_datetime, $sender, $phone ?: null, $desc ?: null, $tracking ?: null, $security ?: null, $disposition]);

    $msg = '<div class="alert alert-success">Entry saved. Serial: ' . htmlspecialchars($serial) . '</div>';
}

// List — global for management
if (is_management() && empty($site_id)) {
    $mp_stmt = $pdo->query("
        SELECT m.*, u.full_name as logged_by, s.name as site_name
        FROM mail_parcel_logs m 
        JOIN users u ON u.id = m.logged_by_user_id 
        JOIN sites s ON s.id = m.site_id
        ORDER BY m.log_datetime DESC LIMIT 20
    ");
    $entries = $mp_stmt->fetchAll();
} else {
    $mp_stmt = $pdo->prepare("
        SELECT m.*, u.full_name as logged_by 
        FROM mail_parcel_logs m 
        JOIN users u ON u.id = m.logged_by_user_id 
        WHERE m.site_id = ? 
        ORDER BY m.log_datetime DESC LIMIT 20
    ");
    $mp_stmt->execute([$site_id]);
    $entries = $mp_stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail &amp; Parcel Register | NGS Ops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="/assets/css/custom.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">NGS Security Ops</a>
    <div class="navbar-nav">
        <a class="nav-link" href="?page=dashboard">Dashboard</a>
        <a class="nav-link" href="?page=daily-logs">Daily Occurrence</a>
        <a class="nav-link active" href="?page=mail-parcel">Mail / Parcel</a>
        <a class="nav-link" href="?page=complaints">Complaints</a>
        <?php if (is_management()): ?>
            <a class="nav-link" href="?page=manage-users">Manage Users</a>
        <?php endif; ?>
        <a class="nav-link text-danger" href="?page=logout">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1">Mail &amp; Parcel Register</h2>
            <p class="text-muted mb-0">Serial number resets monthly</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newMPModal">
            <i class="bi bi-plus-lg me-1"></i> New Entry
        </button>
    </div>

    <?= $msg ?>

    <div class="p-3 border-bottom">
      <div class="filter-input-wrapper">
        <i class="bi bi-search"></i>
        <input type="text" id="parcel-search" class="form-control filter-input" placeholder="Search by sender, tracking, or description...">
      </div>
    </div>
    <table class="table table-striped" id="parcels-table">
        <thead>
            <tr>
                <th>Serial</th>
                <?php if (is_management() && empty($site_id)): ?><th>Site</th><?php endif; ?>
                <th>Date/Time</th>
                <th>Type</th>
                <th>In/Out</th>
                <th>Sender / Recipient</th>
                <th>Phone</th>
                <th>Tracking</th>
                <th>Security</th>
                <th>Logged By</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($entries as $e): ?>
            <tr>
                <td><strong><?= htmlspecialchars($e['serial_number']) ?></strong></td>
                <?php if (is_management() && empty($site_id)): ?><td><?= htmlspecialchars($e['site_name'] ?? '') ?></td><?php endif; ?>
                <td><?= date('Y-m-d H:i', strtotime($e['log_datetime'])) ?></td>
                <td><?= strtoupper($e['log_type']) ?></td>
                <td><?= strtoupper($e['direction']) ?></td>
                <td><?= htmlspecialchars($e['sender_recipient']) ?></td>
                <td><?= htmlspecialchars($e['contact_phone'] ?? '') ?></td>
                <td><?= htmlspecialchars($e['tracking_number'] ?? '') ?></td>
                <td><?= htmlspecialchars($e['security_check'] ?? '') ?></td>
                <td><?= htmlspecialchars($e['logged_by']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal for new entry -->
<div class="modal fade" id="newMPModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <input type="hidden" name="action" value="create_mp">
        <div class="modal-header"><h5>New Mail / Parcel Entry</h5></div>
        <div class="modal-body">
            <div class="row">
                <div class="col-6">
                    <label>Type</label>
                    <select name="log_type" class="form-select" required>
                        <option value="mail">Mail</option>
                        <option value="parcel">Parcel</option>
                    </select>
                </div>
                <div class="col-6">
                    <label>Direction</label>
                    <select name="direction" class="form-select" required>
                        <option value="in">IN (Received)</option>
                        <option value="out">OUT (Dispatched)</option>
                    </select>
                </div>
            </div>
            <div class="mt-2">
                <label>Date &amp; Time</label>
                <input type="datetime-local" name="log_datetime" class="form-control" value="<?= date('Y-m-d\TH:i') ?>" required>
            </div>
            <div class="mt-2">
                <label>Sender / Recipient Name</label>
                <input type="text" name="sender_recipient" class="form-control" required>
            </div>
            <div class="mt-2">
                <label>Contact Phone (if available)</label>
                <input type="text" name="contact_phone" class="form-control" placeholder="Matches visitor/phone requirement">
            </div>
            <div class="mt-2">
                <label>Description / Contents</label>
                <textarea name="description" class="form-control" rows="2"></textarea>
            </div>
            <div class="row mt-2">
                <div class="col-6">
                    <label>Tracking #</label>
                    <input type="text" name="tracking_number" class="form-control">
                </div>
                <div class="col-6">
                    <label>Security Check Result</label>
                    <input type="text" name="security_check" class="form-control" placeholder="Cleared / Flagged">
                </div>
            </div>
            <div class="mt-2">
                <label>Final Disposition</label>
                <input type="text" name="disposition" class="form-control" value="Delivered" placeholder="Delivered / Collected / Held">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Entry</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  if (typeof filterTable === 'function') {
    filterTable('parcel-search', 'parcels-table');
  }
  if (typeof makeTableSortable === 'function') {
    makeTableSortable('parcels-table');
  }
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
