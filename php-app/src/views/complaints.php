<?php
$user = current_user();
$msg = '';

// Handle new complaint
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create_complaint') {
    $site_id = (int)$_POST['site_id'];
    $complainant = trim($_POST['complainant_name']);
    $phone = trim($_POST['complainant_phone'] ?? '');
    $email = trim($_POST['complainant_email'] ?? '');
    $date = $_POST['complaint_date'];
    $category = trim($_POST['category'] ?? '');
    $desc = trim($_POST['description']);
    $priority = $_POST['priority'] ?? 'medium';

    if ($complainant && $desc && $date) {
        $stmt = $pdo->prepare("INSERT INTO complaints 
            (site_id, reported_by_user_id, complainant_name, complainant_phone, complainant_email, complaint_date, category, description, priority, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'open')");
        $stmt->execute([$site_id, $user['id'], $complainant, $phone ?: null, $email ?: null, $date, $category, $desc, $priority]);
        $msg = '<div class="alert alert-success">Complaint logged successfully. Management has full visibility.</div>';
    } else {
        $msg = '<div class="alert alert-danger">Please fill required fields.</div>';
    }
}

// For management: show ALL complaints. For others: only their sites
if (is_management()) {
    $complaints = $pdo->query("
        SELECT c.*, s.name as site_name, u.full_name as reported_by 
        FROM complaints c 
        JOIN sites s ON s.id = c.site_id 
        LEFT JOIN users u ON u.id = c.reported_by_user_id 
        ORDER BY c.complaint_date DESC, c.created_at DESC LIMIT 30
    ")->fetchAll();
} else {
    $site_ids = array_column($allowed_sites, 'id');
    $in = implode(',', array_fill(0, count($site_ids), '?'));
    $stmt = $pdo->prepare("
        SELECT c.*, s.name as site_name, u.full_name as reported_by 
        FROM complaints c 
        JOIN sites s ON s.id = c.site_id 
        LEFT JOIN users u ON u.id = c.reported_by_user_id 
        WHERE c.site_id IN ($in)
        ORDER BY c.complaint_date DESC LIMIT 20
    ");
    $stmt->execute($site_ids);
    $complaints = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints | NGS Security Ops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">NGS Security Ops</a>
    <div class="navbar-nav">
        <a class="nav-link" href="?page=dashboard">Dashboard</a>
        <a class="nav-link" href="?page=daily-logs">Daily Logs</a>
        <a class="nav-link" href="?page=mail-parcel">Mail/Parcel</a>
        <a class="nav-link active" href="?page=complaints">Complaints</a>
        <?php if (is_management()): ?>
            <a class="nav-link" href="?page=manage-users">Manage Users</a>
        <?php endif; ?>
        <a class="nav-link text-danger" href="?page=logout">Logout</a>
    </div>
    <div class="ms-auto text-white small">
        <?= htmlspecialchars($user['full_name']) ?> (<?= $user['role'] ?>)
        <?php if (is_management()): ?>
            | <a href="?page=dashboard&all_sites=1" class="text-warning">View All Sites</a>
        <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Complaints &amp; Issues <small class="text-muted">(Full visibility for Management)</small></h3>
        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#newComplaintModal">+ Log New Complaint</button>
    </div>

    <?= $msg ?>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Site</th>
                        <th>Complainant</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Priority</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($complaints as $c): ?>
                    <tr>
                        <td><?= $c['complaint_date'] ?></td>
                        <td><?= htmlspecialchars($c['site_name']) ?></td>
                        <td><?= htmlspecialchars($c['complainant_name']) ?><br><small class="text-muted"><?= $c['complainant_phone'] ?></small></td>
                        <td><?= htmlspecialchars($c['category'] ?? '-') ?></td>
                        <td style="max-width: 320px"><?= nl2br(htmlspecialchars(mb_substr($c['description'], 0, 140))) ?>...</td>
                        <td><span class="badge bg-<?= $c['priority']=='critical' ? 'danger' : ($c['priority']=='high' ? 'warning' : 'secondary') ?>"><?= strtoupper($c['priority']) ?></span></td>
                        <td><span class="badge bg-<?= $c['status']=='open' ? 'danger' : ($c['status']=='investigating' ? 'warning text-dark' : 'success') ?>"><?= ucfirst($c['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($complaints)): ?>
                    <tr><td colspan="7" class="text-muted p-3">No complaints recorded.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-2 small text-muted">
        All management roles (Chairman, Deputy Manager, HR Manager, Admin) can see complaints from every site.
    </div>
</div>

<!-- New Complaint Modal -->
<div class="modal fade" id="newComplaintModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post">
        <input type="hidden" name="action" value="create_complaint">
        <div class="modal-header">
          <h5 class="modal-title">Log New Complaint / Issue</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <label>Site</label>
              <select name="site_id" class="form-select" required>
                <?php foreach ($allowed_sites as $s): ?>
                  <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label>Date of Complaint</label>
              <input type="date" name="complaint_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
          </div>
          <div class="mt-2">
            <label>Complainant Name</label>
            <input type="text" name="complainant_name" class="form-control" required placeholder="e.g. Parent, Client Manager, Anonymous Staff">
          </div>
          <div class="row mt-2">
            <div class="col-md-6">
              <label>Phone</label>
              <input type="text" name="complainant_phone" class="form-control">
            </div>
            <div class="col-md-6">
              <label>Email</label>
              <input type="email" name="complainant_email" class="form-control">
            </div>
          </div>
          <div class="row mt-2">
            <div class="col-md-6">
              <label>Category</label>
              <input type="text" name="category" class="form-control" placeholder="Guard Behaviour, Theft, Delay, Facility...">
            </div>
            <div class="col-md-6">
              <label>Priority</label>
              <select name="priority" class="form-select">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
              </select>
            </div>
          </div>
          <div class="mt-2">
            <label>Description / Details</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-warning">Log Complaint</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
