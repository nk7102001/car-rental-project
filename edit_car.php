<?php
require_once 'config/database.php';

if (!isLoggedIn() || !isRole('agency')) {
    redirect('login.php');
}

$conn = getDBConnection();
$agencyId = $_SESSION['user_id'];
$carId = intval($_GET['id'] ?? 0);

if (!$carId) {
    setFlash('danger', 'Invalid car ID.');
    redirect('agency_dashboard.php');
}

// Fetch car and confirm ownership
$stmt = $conn->prepare("SELECT * FROM cars WHERE id = ? AND agency_id = ?");
$stmt->bind_param("ii", $carId, $agencyId);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$car) {
    setFlash('danger', 'Car not found or access denied.');
    redirect('agency_dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model  = sanitize($_POST['vehicle_model'] ?? '');
    $number = strtoupper(sanitize($_POST['vehicle_number'] ?? ''));
    $seats  = intval($_POST['seating_capacity'] ?? 0);
    $rent   = floatval($_POST['rent_per_day'] ?? 0);

    if (empty($model))   $errors[] = 'Vehicle model is required.';
    if (empty($number))  $errors[] = 'Vehicle number is required.';
    if ($seats < 1)      $errors[] = 'Seating capacity must be at least 1.';
    if ($rent <= 0)      $errors[] = 'Rent per day must be greater than 0.';

    if (empty($errors)) {
        // Check uniqueness, excluding current car
        $check = $conn->prepare("SELECT id FROM cars WHERE vehicle_number = ? AND id != ?");
        $check->bind_param("si", $number, $carId);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors[] = 'This vehicle number is already used by another car.';
        } else {
            $upd = $conn->prepare("UPDATE cars SET vehicle_model=?, vehicle_number=?, seating_capacity=?, rent_per_day=? WHERE id=? AND agency_id=?");
            $upd->bind_param("ssiidi", $model, $number, $seats, $rent, $carId, $agencyId);
            if ($upd->execute()) {
                setFlash('success', 'Car updated successfully!');
                redirect('agency_dashboard.php');
            } else {
                $errors[] = 'Update failed. Please try again.';
            }
            $upd->close();
        }
        $check->close();
    }
    // Repopulate
    $car['vehicle_model']  = $model;
    $car['vehicle_number'] = $number;
    $car['seating_capacity'] = $seats;
    $car['rent_per_day']   = $rent;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Car - DrivePro</title>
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
        <li class="breadcrumb-item active">Edit Car</li>
      </ol>
    </nav>
    <h1><i class="fas fa-edit me-2" style="color:var(--accent)"></i>Edit Vehicle</h1>
    <p>Update details for <?= sanitize($car['vehicle_model']) ?></p>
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
    <form method="POST" action="edit_car.php?id=<?= $carId ?>" data-validate>
      <div class="mb-4">
        <label class="form-label-custom">Vehicle Model</label>
        <div class="form-icon-wrap">
          <i class="fas fa-car"></i>
          <input type="text" name="vehicle_model" class="form-control-custom" required
                 value="<?= sanitize($car['vehicle_model']) ?>">
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label-custom">Vehicle Registration Number</label>
        <div class="form-icon-wrap">
          <i class="fas fa-id-card"></i>
          <input type="text" name="vehicle_number" class="form-control-custom" required
                 style="text-transform:uppercase;" value="<?= sanitize($car['vehicle_number']) ?>">
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-sm-6">
          <label class="form-label-custom">Seating Capacity</label>
          <div class="form-icon-wrap">
            <i class="fas fa-users"></i>
            <input type="number" name="seating_capacity" class="form-control-custom" min="1" max="50" required
                   value="<?= intval($car['seating_capacity']) ?>">
          </div>
        </div>
        <div class="col-sm-6">
          <label class="form-label-custom">Rent Per Day (&#8377;)</label>
          <div class="form-icon-wrap">
            <i class="fas fa-indian-rupee-sign"></i>
            <input type="number" name="rent_per_day" class="form-control-custom" min="1" step="0.01" required
                   value="<?= number_format($car['rent_per_day'], 2, '.', '') ?>">
          </div>
        </div>
      </div>

      <div class="d-flex gap-3">
        <button type="submit" class="btn-primary-gold flex-grow-1 justify-content-center" style="padding:0.75rem;">
          <i class="fas fa-save me-2"></i>Save Changes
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
