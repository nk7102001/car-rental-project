<?php
require_once 'config/database.php';

$conn = getDBConnection();

// Get all cars with agency info
$cars = $conn->query("
    SELECT c.*, u.name as agency_name, u.phone as agency_phone
    FROM cars c
    JOIN users u ON c.agency_id = u.id
    ORDER BY c.created_at DESC
");

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Browse Cars - DrivePro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'config/navbar.php'; ?>

<!-- Page Header -->
<div class="page-header">
  <div class="container">
    <nav class="page-breadcrumb" aria-label="breadcrumb">
      <ol class="breadcrumb mb-2">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Browse Cars</li>
      </ol>
    </nav>
    <h1><i class="fas fa-car-side me-2" style="color:var(--accent)"></i>Available Vehicles</h1>
    <p><?= $cars->num_rows ?> vehicle<?= $cars->num_rows != 1 ? 's' : '' ?> ready for rental</p>
  </div>
</div>

<div class="container section-py" style="padding-top:2rem;">

  <?php if ($flash): ?>
    <div class="alert-custom alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'warning' ? 'warning' : 'danger') ?>-custom mb-4" data-auto-dismiss>
      <i class="fas fa-<?= $flash['type'] === 'success' ? 'circle-check' : ($flash['type'] === 'warning' ? 'triangle-exclamation' : 'circle-exclamation') ?>"></i>
      <?= sanitize($flash['message']) ?>
    </div>
  <?php endif; ?>

  <!-- Agency notice -->
  <?php if (isLoggedIn() && isRole('agency')): ?>
    <div class="alert-custom alert-warning-custom mb-4">
      <i class="fas fa-triangle-exclamation"></i>
      You are logged in as an <strong>Agency</strong>. Agencies cannot rent cars. Switch to a customer account to make bookings.
    </div>
  <?php elseif (!isLoggedIn()): ?>
    <div class="alert-custom alert-info-custom mb-4">
      <i class="fas fa-circle-info"></i>
      <div>
        <strong>Want to rent a car?</strong>
        <a href="login.php" style="color:var(--info);font-weight:600;">Sign in</a> or
        <a href="register_customer.php" style="color:var(--info);font-weight:600;">create a free account</a> to start booking.
      </div>
    </div>
  <?php endif; ?>

  <?php if ($cars->num_rows === 0): ?>
    <div class="empty-state">
      <i class="fas fa-car"></i>
      <h5>No Cars Available</h5>
      <p>Check back soon - new vehicles are being added regularly.</p>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php while ($car = $cars->fetch_assoc()): ?>
      <div class="col-md-6 col-lg-4">
        <div class="car-card">
          <div class="car-card-header">
            <i class="fas fa-car-side car-icon-large"></i>
            <span class="car-badge">Available</span>
          </div>
          <div class="car-card-body">
            <div class="car-model"><?= sanitize($car['vehicle_model']) ?></div>
            <div class="car-number"><i class="fas fa-id-card me-1"></i><?= sanitize($car['vehicle_number']) ?></div>
            <div class="car-specs">
              <div class="spec-item">
                <i class="fas fa-users"></i>
                <?= $car['seating_capacity'] ?> Seats
              </div>
              <div class="spec-item">
                <i class="fas fa-building"></i>
                <?= sanitize($car['agency_name']) ?>
              </div>
              <div class="spec-item">
                <i class="fas fa-phone"></i>
                <?= sanitize($car['agency_phone']) ?>
              </div>
            </div>
            <div class="car-price">
              <span class="price-amount">&#8377;<?= number_format($car['rent_per_day'], 0) ?></span>
              <span class="price-unit">/ day</span>
            </div>

            <?php if (isLoggedIn() && isRole('customer')): ?>
              <!-- Booking Form for customers -->
              <form action="rent_car.php" method="POST"
                    class="booking-form-card" data-rent-form data-rent-per-day="<?= floatval($car['rent_per_day']) ?>">
                <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
                <div class="row g-2 mb-2">
                  <div class="col-7">
                    <label>Number of Days</label>
                    <select name="days" class="form-select form-select-sm" data-days required>
                      <?php for ($d = 1; $d <= 30; $d++): ?>
                        <option value="<?= $d ?>"><?= $d ?> day<?= $d > 1 ? 's' : '' ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>
                  <div class="col-5">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" required>
                  </div>
                </div>
                <div style="font-size:0.78rem;color:var(--text-mid);margin-bottom:0.75rem;">
                  Total: <strong data-total style="color:var(--accent);">&#8377;<?= number_format($car['rent_per_day'], 2) ?></strong>
                </div>
                <button type="submit" class="btn-primary-gold w-100 justify-content-center" style="font-size:0.85rem;padding:0.5rem 1rem;">
                  <i class="fas fa-key me-2"></i>Rent This Car
                </button>
              </form>

            <?php elseif (isLoggedIn() && isRole('agency')): ?>
              <div style="padding:0.75rem;background:rgba(133,100,4,0.08);border-radius:var(--radius-sm);font-size:0.82rem;color:#856404;text-align:center;">
                <i class="fas fa-ban me-1"></i>Car rental agencies cannot rent cars.
              </div>

            <?php else: ?>
              <a href="login.php" class="btn-primary-gold w-100 justify-content-center" style="font-size:0.88rem;padding:0.6rem 1rem;">
                <i class="fas fa-sign-in-alt me-2"></i>Login to Rent
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>

<?php include 'config/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
