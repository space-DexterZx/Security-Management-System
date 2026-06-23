<?php 
$pageTitle = 'Login | NextGen Shield Security Ops';
include __DIR__ . '/../includes/head.php'; 
?>

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="row justify-content-center w-100">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card shadow">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="brand-logo justify-content-center mb-2">
                            <img src="/assets/img/logo.svg" alt="NextGen Shield" width="48" height="48">
                        </div>
                        <h3 class="fw-bold mb-1">NextGen Shield</h3>
                        <p class="text-muted mb-0 small">Security Operations Portal</p>
                    </div>

                    <?php if (!empty($login_error)): ?>
                        <div class="alert alert-danger py-2"><?= htmlspecialchars($login_error) ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Username</label>
                            <input type="text" name="username" class="form-control" required autofocus value="officer1">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium">Password</label>
                            <input type="password" name="password" class="form-control" required value="officer123">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Sign In</button>
                    </form>

                    <div class="mt-4 pt-3 border-top">
                        <div class="small text-muted text-center">
                            <strong class="text-dark">Demo Accounts</strong><br>
                            <span class="d-block mt-1">officer1 / officer123</span>
                            <span class="d-block">supervisor1 / supervisor123</span>
                            <span class="d-block mt-2"><strong>Management:</strong> chairman, deputy, hr_manager</span>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-center mt-3 text-muted small">
                Digitizing security operations for NextGen Shield
            </p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

