<?php
require_once 'config/database.php';

if (!isLoggedIn() || !isRole('agency')) {
    setFlash('danger', 'Access denied. Agencies only.');
    redirect('login.php');
}

$conn = getDBConnection();
$agencyId = $_SESSION['user_id'];

$bookings = $conn->prepare("
    SELECT
        b.id,
        b.start_date,
        b.days,
        b.total_rent,
        b.created_at,
        c.vehicle_model,
        c.vehicle_number,
        c.rent_per_day,
        u.name as customer_name,
        u.email as customer_email,
        u.phone as customer_phone
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    JOIN users u ON b.customer_id = u.id
    WHERE c.agency_id = ?
    ORDER BY b.created_at DESC
");
$bookings->bind_param("i", $agencyId);
$bookings->execute();
$result = $bookings->get_result();

// Revenue summary
$revenue = $conn->query("
    SELECT COALESCE(SUM(b.total_rent),0) as total, COUNT(b.id) as cnt
    FROM bookings b JOIN cars c ON b.car_id = c.id
    WHERE c.agency_id = $agencyId
")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bookings - DrivePro Agency</title>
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
        <a href="agency_dashboard.php" class="sidebar-nav-item">
          <i class="fas fa-gauge-high"></i>Dashboard
        </a>
        <a href="add_car.php" class="sidebar-nav-item">
          <i class="fas fa-plus-circle"></i>Add New Car
        </a>
        <a href="agency_bookings.php" class="sidebar-nav-item active">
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

      <!-- Main -->
      <div class="col-lg-10">
        <div class="dashboard-content">

          <!-- Summary -->
          <div class="dashboard-welcome fade-in-up mb-4">
            <div style="position:relative;z-index:1;">
              <p style="color:rgba(255,255,255,0.55);font-size:0.82rem;margin-bottom:0.3rem;text-transform:uppercase;letter-spacing:1px;">Booking Management</p>
              <h2 style="font-family:'Playfair Display',serif;color:#fff;font-size:1.7rem;margin-bottom:0.3rem;">
                All Bookings
              </h2>
              <p style="color:rgba(255,255,255,0.6);font-size:0.88rem;margin:0;">
                <?= $revenue['cnt'] ?> total booking<?= $revenue['cnt'] != 1 ? 's' : '' ?> &nbsp;·&nbsp;
                Total Revenue: <strong style="color:var(--accent);">&#8377;<?= number_format($revenue['total'], 2) ?></strong>
              </p>
            </div>
          </div>

          <!-- Bookings Table -->
          <div class="table-card fade-in-up">
            <div class="table-card-header">
              <h5 class="table-card-title"><i class="fas fa-calendar-check me-2 text-gold"></i>Customer Bookings</h5>
            </div>

            <?php if ($result->num_rows === 0): ?>
              <div class="empty-state">
                <i class="fas fa-calendar-xmark"></i>
                <h5>No Bookings Yet</h5>
                <p>When customers book your cars, they'll appear here.</p>
              </div>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table-custom">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Customer</th>
                      <th>Vehicle</th>
                      <th>Start Date</th>
                      <th>Days</th>
                      <th>Rate/Day</th>
                      <th>Total Rent</th>
                      <th>Booked On</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; while ($b = $result->fetch_assoc()): ?>
                    <tr>
                      <td style="color:var(--text-light);font-size:0.8rem;"><?= $i++ ?></td>
                      <td>
                        <div style="font-weight:600;"><?= sanitize($b['customer_name']) ?></div>
                        <div style="font-size:0.78rem;color:var(--text-light);"><?= sanitize($b['customer_email']) ?></div>
                        <?php if ($b['customer_phone']): ?>
                          <div style="font-size:0.78rem;color:var(--text-light);"><i class="fas fa-phone me-1"></i><?= sanitize($b['customer_phone']) ?></div>
                        <?php endif; ?>
                      </td>
                      <td>
                        <div style="font-weight:600;"><?= sanitize($b['vehicle_model']) ?></div>
                        <span class="badge-custom badge-dark"><?= sanitize($b['vehicle_number']) ?></span>
                      </td>
                      <td><?= date('d M Y', strtotime($b['start_date'])) ?></td>
                      <td>
                        <span class="badge-custom badge-gold"><?= $b['days'] ?> day<?= $b['days'] > 1 ? 's' : '' ?></span>
                      </td>
                      <td>₹<?= number_format($b['rent_per_day'], 2) ?></td>
                      <td style="font-weight:700;color:var(--accent);">&#8377;<?= number_format($b['total_rent'], 2) ?></td>
                      <td style="font-size:0.78rem;color:var(--text-light);"><?= date('d M Y, g:i A', strtotime($b['created_at'])) ?></td>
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
