<?php
// Very simple session auth for MVP
session_start();

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: index.php?page=login');
        exit;
    }
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function has_role($role) {
    $u = current_user();
    return $u && $u['role'] === $role;
}

// Management roles have full visibility across all incidents, complaints, logs, and sites
function is_management() {
    $u = current_user();
    if (!$u) return false;
    $management_roles = ['chairman', 'deputy_manager', 'hr_manager', 'admin', 'management'];
    return in_array($u['role'], $management_roles);
}

function user_can_access_site($site_id) {
    $u = current_user();
    if (!$u) return false;
    if (is_management()) return true;
    // For MVP: check if default or assigned. In real would query user_sites.
    return $u['default_site_id'] == $site_id;
}

// Get all sites for management, or filtered for others
function get_allowed_sites($pdo, $user) {
    if (is_management()) {
        $stmt = $pdo->query("SELECT * FROM sites WHERE status = 'active' ORDER BY name");
        return $stmt->fetchAll();
    }
    $stmt = $pdo->prepare("
        SELECT s.* FROM sites s
        LEFT JOIN user_sites us ON us.site_id = s.id
        WHERE s.status = 'active' AND (us.user_id = ? OR s.id = ?)
        GROUP BY s.id ORDER BY s.name
    ");
    $stmt->execute([$user['id'], $user['default_site_id'] ?? 0]);
    return $stmt->fetchAll();
}

function login_user($user_row) {
    $_SESSION['user_id'] = $user_row['id'];
    $_SESSION['user'] = $user_row;
}

function logout() {
    session_destroy();
}
