<?php
require_once 'config/database.php';

// Must be POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('available_cars.php');
}

// Case 2: Not logged in
if (!isLoggedIn()) {
    setFlash('info', 'Please log in to rent a car.');
    redirect('login.php');
}

// Case 3: Agency logged in
if (isRole('agency')) {
    setFlash('warning', 'Car rental agencies cannot rent cars.');
    redirect('available_cars.php');
}

// Case 1: Customer
$carId     = intval($_POST['car_id'] ?? 0);
$days      = intval($_POST['days'] ?? 0);
$startDate = sanitize($_POST['start_date'] ?? '');

$errors = [];

if (!$carId)       $errors[] = 'Invalid car selection.';
if ($days < 1)     $errors[] = 'Number of days must be at least 1.';
if (empty($startDate)) $errors[] = 'Start date is required.';
elseif (strtotime($startDate) < strtotime(date('Y-m-d'))) {
    $errors[] = 'Start date cannot be in the past.';
}

if (!empty($errors)) {
    setFlash('danger', implode(' ', $errors));
    redirect('available_cars.php');
}

$conn = getDBConnection();

// Fetch car details
$stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->bind_param("i", $carId);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$car) {
    setFlash('danger', 'Car not found.');
    redirect('available_cars.php');
}

$totalRent  = $car['rent_per_day'] * $days;
$customerId = $_SESSION['user_id'];

$insert = $conn->prepare("INSERT INTO bookings (customer_id, car_id, start_date, days, total_rent) VALUES (?, ?, ?, ?, ?)");
$insert->bind_param("iisid", $customerId, $carId, $startDate, $days, $totalRent);

if ($insert->execute()) {
    $msg = sprintf(
        'Booking confirmed! %s rented for %d day(s) starting %s. Total: ₹%s',
        $car['vehicle_model'],
        $days,
        date('d M Y', strtotime($startDate)),
        number_format($totalRent, 2)
    );
    setFlash('success', $msg);
} else {
    setFlash('danger', 'Booking failed. Please try again.');
}
$insert->close();

redirect('available_cars.php');
?>
