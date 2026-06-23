<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../src/includes/auth.php';

$page = $_GET['page'] ?? 'dashboard';

// Handle logout
if ($page === 'logout') {
    logout();
    header('Location: index.php?page=login');
    exit;
}

// Public pages
if ($page === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Dev helper: allow common passwords if hash doesn't match yet
        $dev_ok = in_array($password, ['officer123','supervisor123','admin123','chairman','deputy','hr_manager']) && $user;

        if ($user && (password_verify($password, $user['password_hash']) || $dev_ok)) {
            login_user($user);
            // Update last login
            $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
            header('Location: index.php?page=dashboard');
            exit;
        }
        $login_error = "Invalid username or password";
    }
    include __DIR__ . '/../src/views/login.php';
    exit;
}

require_login(); // protect everything below

// Site switching (management can see globally)
$user = current_user();
$allowed_sites = get_allowed_sites($pdo, $user);

$current_site_id = $_SESSION['current_site_id'] ?? ($user['default_site_id'] ?? null);

if (isset($_GET['switch_site']) && is_numeric($_GET['switch_site'])) {
    $_SESSION['current_site_id'] = (int)$_GET['switch_site'];
    $current_site_id = $_SESSION['current_site_id'];
    header('Location: index.php?page=' . $page);
    exit;
}

if (isset($_GET['all_sites']) && is_management()) {
    $current_site_id = null;
    $_SESSION['current_site_id'] = null;
    header('Location: index.php?page=' . $page);
    exit;
}

if (!$current_site_id && count($allowed_sites) > 0 && !is_management()) {
    $current_site_id = $allowed_sites[0]['id'];
    $_SESSION['current_site_id'] = $current_site_id;
}

// Routing - role aware dashboards + new management pages
switch ($page) {
    case 'dashboard':
        if (is_management()) {
            $role = $user['role'];
            $dash_file = __DIR__ . '/../src/views/dashboards/' . $role . '.php';
            if (file_exists($dash_file)) {
                include $dash_file;
            } else {
                // Direct management access
                $pageTitle = ucwords(str_replace('_', ' ', $user['role'])) . ' Dashboard | NextGen Shield';
                include __DIR__ . '/../src/includes/head.php';
                include __DIR__ . '/../src/includes/navbar.php';
                include __DIR__ . '/../src/views/dashboards/management.php';
            }
        } else {
            include __DIR__ . '/../src/views/dashboard.php';
        }
        break;

    case 'add-occurrence':
    case 'daily-logs':
        include __DIR__ . '/../src/views/daily_occurrence.php';
        break;

    case 'mail-parcel':
        include __DIR__ . '/../src/views/mail_parcel.php';
        break;

    case 'complaints':
        include __DIR__ . '/../src/views/complaints.php';
        break;

    case 'manage-users':
        // Only management + admin can add users
        if (!is_management() && !has_role('admin')) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        include __DIR__ . '/../src/views/manage_users.php';
        break;

    default:
        include __DIR__ . '/../src/views/dashboard.php';
}
