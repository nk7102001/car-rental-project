<?php
// requires session to be started (handled in config/database.php)
?>
<nav class="navbar navbar-expand-lg site-navbar sticky-top navbar-dark">
  <div class="container">
    <a class="navbar-brand navbar-brand-logo" href="index.php">
      <i class="fas fa-car-side me-2"></i>Drive<span>Pro</span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'available_cars.php' ? 'active' : '' ?>" href="available_cars.php">Browse Cars</a>
        </li>
        <?php if (isLoggedIn() && isRole('agency')): ?>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'agency_dashboard.php' ? 'active' : '' ?>" href="agency_dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'add_car.php' ? 'active' : '' ?>" href="add_car.php">Add Car</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'agency_bookings.php' ? 'active' : '' ?>" href="agency_bookings.php">Bookings</a>
        </li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav align-items-center gap-2">
        <?php if (isLoggedIn()): ?>
          <li class="nav-item">
            <span class="nav-link" style="color:rgba(255,255,255,0.55); font-size:0.85rem;">
              <i class="fas fa-user-circle me-1" style="color:var(--accent)"></i>
              <?= sanitize($_SESSION['name']) ?>
              <span style="color:var(--accent);font-size:0.75rem;margin-left:0.3rem;">(<?= ucfirst($_SESSION['role']) ?>)</span>
            </span>
          </li>
          <li class="nav-item">
            <a class="nav-link btn-nav-login" href="logout.php">
              <i class="fas fa-sign-out-alt me-1"></i>Logout
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link btn-nav-login" href="login.php">Login</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link btn-nav-register dropdown-toggle" href="#" data-bs-toggle="dropdown">Register</a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius:10px;min-width:180px;">
              <li><a class="dropdown-item py-2" href="register_customer.php"><i class="fas fa-user me-2 text-muted"></i>As Customer</a></li>
              <li><a class="dropdown-item py-2" href="register_agency.php"><i class="fas fa-building me-2 text-muted"></i>As Agency</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
