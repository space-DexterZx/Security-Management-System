<?php
// Professional Management Dashboard
// Note: Head and navbar are included by the calling file

$user = current_user() ?? [];
$role_title = ucwords(str_replace('_', ' ', $user['role'] ?? 'Management'));
?>

// Get global stats
$total_sites = $pdo->query("SELECT COUNT(*) FROM sites WHERE status='active'")->fetchColumn();
$open_complaints = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status IN ('open','investigating')")->fetchColumn();
$incident_count = $pdo->query("SELECT COUNT(*) FROM daily_occurrence_logs WHERE has_incident=1 AND log_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();
$total_logs_month = $pdo->query("SELECT COUNT(*) FROM daily_occurrence_logs WHERE log_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();

// Recent incidents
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

// Recent logs
$recent_logs = $pdo->query("
    SELECT d.*, s.name as site_name, u.full_name as officer
    FROM daily_occurrence_logs d
    JOIN sites s ON s.id = d.site_id
    JOIN users u ON u.id = d.officer_user_id
    ORDER BY d.log_date DESC, d.created_at DESC LIMIT 6
")->fetchAll();
?>

<div class="container mt-4">
    <div class="page-header d-flex justify-content-between align-items-end">
        <div>
            <h2 class="mb-1"><?= $role_title ?> Dashboard</h2>
            <p class="text-muted mb-0">Full visibility across all sites, incidents, and complaints</p>
        </div>
        <div>
            <a href="?page=complaints" class="btn btn-warning">
                <i class="bi bi-plus-lg me-1"></i> Log Complaint
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4 management-stats">
        <div class="col-6 col-md-3">
            <div class="kpi-card">
                <div class="text-primary mb-1"><i class="bi bi-building fs-4"></i></div>
                <h3><?= $total_sites ?></h3>
                <div class="label">Active Sites</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="kpi-card">
                <div class="text-danger mb-1"><i class="bi bi-exclamation-triangle fs-4"></i></div>
                <h3><?= $open_complaints ?></h3>
                <div class="label">Open Complaints</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="kpi-card">
                <div class="text-warning mb-1"><i class="bi bi-flag fs-4"></i></div>
                <h3><?= $incident_count ?></h3>
                <div class="label">Incidents (30 days)</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="kpi-card">
                <div class="text-success mb-1"><i class="bi bi-journal-text fs-4"></i></div>
                <h3><?= $total_logs_month ?></h3>
                <div class="label">Daily Logs (30 days)</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Recent Incidents -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold"><i class="bi bi-flag me-2"></i>Recent Incidents</span>
                    <div class="filter-input-wrapper" style="max-width:180px;">
                        <i class="bi bi-search"></i>
                        <input type="text" id="mgmt-incident-search" class="form-control filter-input form-control-sm" placeholder="Filter">
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover" id="mgmt-incidents-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Site</th>
                                <th>Incident</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_incidents as $inc): ?>
                            <tr>
                                <td class="text-nowrap"><?= $inc['log_date'] ?></td>
                                <td><?= htmlspecialchars($inc['site_name']) ?></td>
                                <td>
                                    <span class="badge bg-danger me-1">Incident</span>
                                    <span class="small text-danger"><?= htmlspecialchars($inc['incident_summary'] ?? 'See log') ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_incidents)): ?>
                            <tr><td colspan="3" class="text-muted text-center py-3">No recent incidents</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Open Complaints -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold"><i class="bi bi-exclamation-triangle me-2"></i>Open Complaints</span>
                    <div class="filter-input-wrapper" style="max-width:180px;">
                        <i class="bi bi-search"></i>
                        <input type="text" id="mgmt-complaint-search" class="form-control filter-input form-control-sm" placeholder="Filter">
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover" id="mgmt-complaints-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Site</th>
                                <th>Complainant</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_complaints as $comp): ?>
                            <tr>
                                <td><?= $comp['complaint_date'] ?></td>
                                <td><?= htmlspecialchars($comp['site_name']) ?></td>
                                <td><?= htmlspecialchars($comp['complainant_name']) ?></td>
                                <td><span class="badge bg-danger"><?= ucfirst($comp['status']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_complaints)): ?>
                            <tr><td colspan="4" class="text-muted text-center py-3">No open complaints</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Activity -->
    <div class="card mt-3">
        <div class="card-header">
            <span class="fw-semibold"><i class="bi bi-activity me-2"></i>Latest Activity Across All Sites</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Site</th>
                        <th>Officer</th>
                        <th>Preview</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_logs as $log): ?>
                    <tr>
                        <td class="text-nowrap"><?= $log['log_date'] ?></td>
                        <td><?= htmlspecialchars($log['site_name']) ?></td>
                        <td><?= htmlspecialchars($log['officer']) ?></td>
                        <td class="small text-muted"><?= htmlspecialchars(mb_substr($log['observations'], 0, 70)) ?>...</td>
                        <td>
                            <?php if ($log['has_incident']): ?>
                                <span class="badge bg-danger">Incident</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 alert alert-light border small">
        <i class="bi bi-info-circle me-1"></i> 
        As a management user, you have full access to all data across every site and client.
    </div>
</div>

<script>
  if (typeof filterTable === 'function') {
    filterTable('mgmt-incident-search', 'mgmt-incidents-table');
    filterTable('mgmt-complaint-search', 'mgmt-complaints-table');
  }
  if (typeof makeTableSortable === 'function') {
    makeTableSortable('mgmt-incidents-table');
    makeTableSortable('mgmt-complaints-table');
  }
</script>


