<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NextGen Shield - Security Ops | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">NextGen Shield<br><small class="text-muted">Security Operations</small></h3>

                    <?php if (!empty($login_error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($login_error) ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required autofocus value="officer1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required value="officer123">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Sign In</button>
                    </form>

                    <div class="mt-3 small text-muted">
                        <strong>Dev logins:</strong><br>
                        officer1 / officer123 &nbsp; | &nbsp; supervisor1 / supervisor123<br>
                        <strong>Management:</strong><br>
                        chairman / chairman &nbsp; | &nbsp; deputy / deputy &nbsp; | &nbsp; hr_manager / hr_manager<br>
                        admin / admin123
                    </div>
                </div>
            </div>
            <p class="text-center mt-3 text-muted small">Digitizing Daily Operations &amp; Registers</p>
        </div>
    </div>
</div>
</body>
</html>
