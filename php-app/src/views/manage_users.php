<?php
$user = current_user();
$msg = '';

$management_role_options = [
    'chairman' => 'Chairman',
    'deputy_manager' => 'Deputy Manager',
    'hr_manager' => 'HR Manager',
    'management' => 'Management (General)',
    'admin' => 'Admin (Full Access)',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_user') {
    $username = trim($_POST['username']);
    $full_name = trim($_POST['full_name']);
    $role = $_POST['role'];
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'];

    if ($username && $full_name && $role && $password) {
        // Check if username exists
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $msg = '<div class="alert alert-danger">Username already exists.</div>';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, role, phone, email, is_active) 
                                   VALUES (?, ?, ?, ?, ?, ?, 1)");
            $stmt->execute([$username, $hash, $full_name, $role, $phone ?: null, $email ?: null]);
            $msg = '<div class="alert alert-success">New management user <strong>' . htmlspecialchars($full_name) . '</strong> (' . $role . ') created successfully. They now have full visibility.</div>';
        }
    } else {
        $msg = '<div class="alert alert-danger">All required fields must be filled.</div>';
    }
}

// List current management users
$mgmt_users = $pdo->query("
    SELECT id, username, full_name, role, phone, email, last_login 
    FROM users 
    WHERE role IN ('chairman','deputy_manager','hr_manager','management','admin')
    ORDER BY role, full_name
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Management Users | NGS Ops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="/assets/css/custom.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">NGS Security Ops</a>
    <div class="navbar-nav">
        <a class="nav-link" href="?page=dashboard">Dashboard</a>
        <a class="nav-link" href="?page=complaints">Complaints</a>
        <a class="nav-link active" href="?page=manage-users">Manage Users</a>
        <a class="nav-link text-danger" href="?page=logout">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="page-header">
        <h2 class="mb-1">Manage Management Users</h2>
        <p class="text-muted mb-0">Add new Chairman, Deputy Manager, HR Manager or other management roles</p>
    </div>
    <p class="text-muted">Use this form to add Chairman, Deputy Manager, HR Manager, or any future management role. These users will automatically have full access to all incidents, complaints, and data across every site.</p>

    <?= $msg ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="action" value="add_user">
                <div class="row">
                    <div class="col-md-4">
                        <label>Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Username (login)</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Role</label>
                        <select name="role" class="form-select" required>
                            <?php foreach ($management_role_options as $val => $label): ?>
                                <option value="<?= $val ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Temporary Password</label>
                        <input type="text" name="password" class="form-control" value="Welcome123" required>
                        <div class="form-text">User should change on first login.</div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Create Management User</button>
            </form>
        </div>
    </div>

    <h5>Current Management Users</h5>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Username</th>
                <th>Role</th>
                <th>Phone</th>
                <th>Last Login</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($mgmt_users as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['full_name']) ?></td>
                <td><?= htmlspecialchars($m['username']) ?></td>
                <td><span class="badge bg-dark"><?= str_replace('_', ' ', $m['role']) ?></span></td>
                <td><?= htmlspecialchars($m['phone'] ?? '-') ?></td>
                <td><?= $m['last_login'] ? date('Y-m-d H:i', strtotime($m['last_login'])) : 'Never' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
