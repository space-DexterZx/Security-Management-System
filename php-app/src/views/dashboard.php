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
<?php 
$pageTitle = 'Dashboard | NextGen Shield Security Ops';
include __DIR__ . '/../includes/head.php';
?>
<body>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1">Dashboard</h2>
        </div>
        <div>
            <a href="?page=add-occurrence" class="btn btn-success">+ New Daily Log</a>
            <a href="?page=mail-parcel" class="btn btn-outline-primary">+ Mail/Parcel Entry</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Recent Daily Occurrence Logs</span>
                    <div class="filter-input-wrapper" style="max-width: 220px;">
                        <i class="bi bi-search"></i>
                        <input type="text" id="dash-log-search" class="form-control filter-input form-control-sm" placeholder="Filter...">
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0" id="dash-logs-table">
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
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Recent Mail &amp; Parcels</span>
                    <div class="filter-input-wrapper" style="max-width: 220px;">
                        <i class="bi bi-search"></i>
                        <input type="text" id="dash-parcel-search" class="form-control filter-input form-control-sm" placeholder="Filter...">
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0" id="dash-parcels-table">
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

<script>
  if (typeof filterTable === 'function') {
    filterTable('dash-log-search', 'dash-logs-table');
    filterTable('dash-parcel-search', 'dash-parcels-table');
  }
  if (typeof makeTableSortable === 'function') {
    makeTableSortable('dash-logs-table');
    makeTableSortable('dash-parcels-table');
  }
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
