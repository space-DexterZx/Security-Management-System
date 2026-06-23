<?php
// Professional Navbar Component
$user = current_user() ?? null;
?>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="/assets/img/logo.svg" alt="NextGen Shield" width="28" height="28" class="me-2">
      <span>NextGen Shield</span>
      <small class="ms-2 text-white-50 d-none d-sm-inline">Ops</small>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <?php if ($user): ?>
      <div class="navbar-nav me-auto">
        <a class="nav-link <?= ($page ?? 'dashboard') === 'dashboard' ? 'active' : '' ?>" href="?page=dashboard">
          <i class="bi bi-speedometer2 me-1"></i> Dashboard
        </a>

        <a class="nav-link <?= ($page ?? '') === 'daily-logs' ? 'active' : '' ?>" href="?page=daily-logs">
          <i class="bi bi-journal-text me-1"></i> Daily Logs
        </a>

        <a class="nav-link <?= ($page ?? '') === 'mail-parcel' ? 'active' : '' ?>" href="?page=mail-parcel">
          <i class="bi bi-box-seam me-1"></i> Mail / Parcel
        </a>

        <a class="nav-link <?= ($page ?? '') === 'complaints' ? 'active' : '' ?>" href="?page=complaints">
          <i class="bi bi-exclamation-triangle me-1"></i> Complaints
        </a>

        <?php if (is_management()): ?>
        <a class="nav-link <?= ($page ?? '') === 'manage-users' ? 'active' : '' ?>" href="?page=manage-users">
          <i class="bi bi-people me-1"></i> Manage Users
        </a>
        <?php endif; ?>
      </div>

      <div class="d-flex align-items-center gap-3">
        <?php if (is_management()): ?>
          <a href="?page=dashboard&all_sites=1" class="btn btn-sm btn-outline-light d-flex align-items-center">
            <i class="bi bi-globe me-1"></i> 
            <span class="d-none d-md-inline">All Sites</span>
          </a>
        <?php endif; ?>

        <!-- Dark Mode Toggle -->
        <button id="theme-toggle" class="theme-toggle btn btn-sm" title="Toggle dark mode">
          <i class="bi bi-moon-stars-fill"></i>
        </button>

        <div class="dropdown">
          <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
            <div class="text-end me-2 d-none d-md-block">
              <div class="small fw-semibold"><?= htmlspecialchars($user['full_name']) ?></div>
              <div class="text-white-50" style="font-size: 0.7rem;"><?= ucfirst(str_replace('_', ' ', $user['role'])) ?></div>
            </div>
            <i class="bi bi-person-circle fs-4"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><span class="dropdown-item-text small text-muted"><?= htmlspecialchars($user['full_name']) ?></span></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="?page=logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</nav>
