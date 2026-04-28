<?php
require_once 'config/database.php';

if (!isLoggedIn() || !isRole('agency')) {
    redirect('login.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model    = sanitize($_POST['vehicle_model'] ?? '');
    $number   = strtoupper(sanitize($_POST['vehicle_number'] ?? ''));
    $seats    = intval($_POST['seating_capacity'] ?? 0);
    $rent     = floatval($_POST['rent_per_day'] ?? 0);
    $agencyId = $_SESSION['user_id'];

    if (empty($model))   $errors[] = 'Vehicle model is required.';
    if (empty($number))  $errors[] = 'Vehicle number is required.';
    if ($seats < 1 || $seats > 50) $errors[] = 'Seating capacity must be between 1 and 50.';
    if ($rent <= 0)      $errors[] = 'Rent per day must be greater than 0.';

    if (empty($errors)) {
        $conn = getDBConnection();
        $check = $conn->prepare("SELECT id FROM cars WHERE vehicle_number = ?");
        $check->bind_param("s", $number);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors[] = 'This vehicle number is already registered.';
        } else {
            $stmt = $conn->prepare("INSERT INTO cars (agency_id, vehicle_model, vehicle_number, seating_capacity, rent_per_day) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issid", $agencyId, $model, $number, $seats, $rent);
            if ($stmt->execute()) {
                setFlash('success', 'Car "' . $model . '" added successfully!');
                redirect('agency_dashboard.php');
            } else {
                $errors[] = 'Failed to add car. Please try again.';
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Car - DrivePro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'config/navbar.php'; ?>

<div class="page-header">
  <div class="container">
    <nav class="page-breadcrumb" aria-label="breadcrumb">
      <ol class="breadcrumb mb-2">
        <li class="breadcrumb-item"><a href="agency_dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Add Car</li>
      </ol>
    </nav>
    <h1><i class="fas fa-plus-circle me-2" style="color:var(--accent)"></i>Add New Vehicle</h1>
    <p>List a new car to your agency's fleet</p>
  </div>
</div>

<div class="container" style="max-width:620px;margin-bottom:3rem;">

  <?php if (!empty($errors)): ?>
    <div class="alert-custom alert-danger-custom mb-4" data-auto-dismiss>
      <div>
        <i class="fas fa-circle-exclamation me-2"></i>
        <?php foreach ($errors as $e): ?><div><?= sanitize($e) ?></div><?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="form-card fade-in-up" style="max-width:100%;">
    <form method="POST" action="add_car.php" data-validate>
      <div class="mb-4">
        <label class="form-label-custom">Vehicle Model</label>
        <div class="form-icon-wrap">
          <i class="fas fa-car"></i>
          <input type="text" name="vehicle_model" class="form-control-custom" placeholder="e.g. Toyota Innova Crysta" required
                 value="<?= sanitize($_POST['vehicle_model'] ?? '') ?>">
        </div>
        <p style="font-size:0.75rem;color:var(--text-light);margin-top:0.3rem;">Enter the full make and model name.</p>
      </div>

      <div class="mb-4">
        <label class="form-label-custom">Vehicle Registration Number</label>
        <div class="form-icon-wrap">
          <i class="fas fa-id-card"></i>
          <input type="text" name="vehicle_number" class="form-control-custom" placeholder="e.g. MH-01-AB-1234" required
                 style="text-transform:uppercase;" value="<?= sanitize($_POST['vehicle_number'] ?? '') ?>">
        </div>
        <p style="font-size:0.75rem;color:var(--text-light);margin-top:0.3rem;">Must be a unique registration number.</p>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-sm-6">
          <label class="form-label-custom">Seating Capacity</label>
          <div class="form-icon-wrap">
            <i class="fas fa-users"></i>
            <input type="number" name="seating_capacity" class="form-control-custom" placeholder="5" min="1" max="50" required
                   value="<?= sanitize($_POST['seating_capacity'] ?? '') ?>">
          </div>
        </div>
        <div class="col-sm-6">
          <label class="form-label-custom">Rent Per Day (&#8377;)</label>
          <div class="form-icon-wrap">
            <i class="fas fa-indian-rupee-sign"></i>
            <input type="number" name="rent_per_day" class="form-control-custom" placeholder="1500" min="1" step="0.01" required
                   value="<?= sanitize($_POST['rent_per_day'] ?? '') ?>">
          </div>
        </div>
      </div>

      <div class="d-flex gap-3">
        <button type="submit" class="btn-primary-gold flex-grow-1 justify-content-center" style="padding:0.75rem;">
          <i class="fas fa-plus me-2"></i>Add Vehicle
        </button>
        <a href="agency_dashboard.php" class="btn-outline-dark-custom" style="padding:0.75rem 1.5rem;">
          Cancel
        </a>
      </div>
    </form>
  </div>
</div>

<?php include 'config/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
