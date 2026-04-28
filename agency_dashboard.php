<?php
require_once 'config/database.php';

if (!isLoggedIn() || !isRole('agency')) {
    setFlash('danger', 'Access denied. Agencies only.');
    redirect('login.php');
}

$conn = getDBConnection();
$agencyId = $_SESSION['user_id'];

// Stats
$totalCars = $conn->query("SELECT COUNT(*) as cnt FROM cars WHERE agency_id = $agencyId")->fetch_assoc()['cnt'];
$totalBookings = $conn->query("SELECT COUNT(*) as cnt FROM bookings b JOIN cars c ON b.car_id = c.id WHERE c.agency_id = $agencyId")->fetch_assoc()['cnt'];
$totalRevenue = $conn->query("SELECT COALESCE(SUM(b.total_rent),0) as total FROM bookings b JOIN cars c ON b.car_id = c.id WHERE c.agency_id = $agencyId")->fetch_assoc()['total'];

// Cars
$carsResult = $conn->query("SELECT * FROM cars WHERE agency_id = $agencyId ORDER BY created_at DESC");

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - DrivePro Agency</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'config/navbar.php'; ?>

<div class="dashboard-layout">
  <div class="container-fluid p-0">
    <div class="row g-0">

      <!-- Sidebar -->
      <div class="col-lg-2 dashboard-sidebar d-none d-lg-block">
        <div class="sidebar-agency-name">
          <div class="sidebar-avatar"><i class="fas fa-building"></i></div>
          <div class="sidebar-name"><?= sanitize($_SESSION['name']) ?></div>
          <div class="sidebar-role">Agency</div>
        </div>
        <a href="agency_dashboard.php" class="sidebar-nav-item active">
          <i class="fas fa-gauge-high"></i>Dashboard
        </a>
        <a href="add_car.php" class="sidebar-nav-item">
          <i class="fas fa-plus-circle"></i>Add New Car
        </a>
        <a href="agency_bookings.php" class="sidebar-nav-item">
          <i class="fas fa-calendar-check"></i>View Bookings
        </a>
        <a href="available_cars.php" class="sidebar-nav-item">
          <i class="fas fa-car-side"></i>Browse Listings
        </a>
        <hr style="border-color:rgba(255,255,255,0.08);margin:1rem 1.5rem;">
        <a href="logout.php" class="sidebar-nav-item" style="color:rgba(255,100,100,0.7);">
          <i class="fas fa-sign-out-alt"></i>Logout
        </a>
      </div>

      <!-- Main Content -->
      <div class="col-lg-10">
        <div class="dashboard-content">

          <?php if ($flash): ?>
            <div class="alert-custom alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>-custom" data-auto-dismiss>
              <i class="fas fa-<?= $flash['type'] === 'success' ? 'circle-check' : 'circle-exclamation' ?>"></i>
              <?= sanitize($flash['message']) ?>
            </div>
          <?php endif; ?>

          <!-- Welcome Banner -->
          <div class="dashboard-welcome fade-in-up">
            <div style="position:relative;z-index:1;">
              <p style="color:rgba(255,255,255,0.55);font-size:0.82rem;margin-bottom:0.3rem;text-transform:uppercase;letter-spacing:1px;">Agency Dashboard</p>
              <h2 style="font-family:'Playfair Display',serif;color:#fff;font-size:1.7rem;margin-bottom:0.5rem;">
                Welcome, <?= sanitize($_SESSION['name']) ?>
              </h2>
              <p style="color:rgba(255,255,255,0.6);font-size:0.88rem;margin:0;">
                Manage your fleet and track bookings from one place.
              </p>
            </div>
          </div>

          <!-- Stats -->
          <div class="row g-3 mb-4">
            <div class="col-sm-4">
              <div class="stat-card fade-in-up delay-1">
                <div class="stat-icon gold"><i class="fas fa-car-side"></i></div>
                <div>
                  <div class="stat-value"><?= $totalCars ?></div>
                  <div class="stat-label">Cars Listed</div>
                </div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-card fade-in-up delay-2">
                <div class="stat-icon dark"><i class="fas fa-calendar-check"></i></div>
                <div>
                  <div class="stat-value"><?= $totalBookings ?></div>
                  <div class="stat-label">Total Bookings</div>
                </div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="stat-card fade-in-up delay-3">
                <div class="stat-icon gold"><i class="fas fa-indian-rupee-sign"></i></div>
                <div>
                  <div class="stat-value">&#8377;<?= number_format($totalRevenue, 0) ?></div>
                  <div class="stat-label">Total Revenue</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Cars Table -->
          <div class="table-card fade-in-up">
            <div class="table-card-header">
              <h5 class="table-card-title"><i class="fas fa-car me-2 text-gold"></i>Your Fleet</h5>
              <a href="add_car.php" class="btn-primary-gold" style="font-size:0.82rem;padding:0.4rem 1rem;">
                <i class="fas fa-plus me-1"></i>Add Car
              </a>
            </div>

            <?php if ($carsResult->num_rows === 0): ?>
              <div class="empty-state">
                <i class="fas fa-car"></i>
                <h5>No Cars Yet</h5>
                <p>Add your first vehicle to start receiving bookings.</p>
                <a href="add_car.php" class="btn-primary-gold mt-2">
                  <i class="fas fa-plus me-2"></i>Add First Car
                </a>
              </div>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table-custom">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Vehicle Model</th>
                      <th>Reg. Number</th>
                      <th>Seats</th>
                      <th>Rate/Day</th>
                      <th>Added</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; while ($car = $carsResult->fetch_assoc()): ?>
                    <tr>
                      <td style="color:var(--text-light);font-size:0.8rem;"><?= $i++ ?></td>
                      <td>
                        <div style="font-weight:600;color:var(--text-dark);"><?= sanitize($car['vehicle_model']) ?></div>
                      </td>
                      <td><span class="badge-custom badge-dark"><?= sanitize($car['vehicle_number']) ?></span></td>
                      <td><?= $car['seating_capacity'] ?> <span style="color:var(--text-light);font-size:0.8rem;">seats</span></td>
                      <td style="font-weight:600;color:var(--accent);">&#8377;<?= number_format($car['rent_per_day'], 2) ?></td>
                      <td style="font-size:0.82rem;color:var(--text-light);"><?= date('d M Y', strtotime($car['created_at'])) ?></td>
                      <td>
                        <a href="edit_car.php?id=<?= $car['id'] ?>" class="btn-outline-dark-custom" style="font-size:0.78rem;padding:0.35rem 0.85rem;">
                          <i class="fas fa-edit me-1"></i>Edit
                        </a>
                      </td>
                    </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'config/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
