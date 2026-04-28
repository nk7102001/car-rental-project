<?php
require_once 'config/database.php';

if (isLoggedIn()) redirect('index.php');

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $phone    = sanitize($_POST['phone'] ?? '');

    if (empty($name))     $errors[] = 'Full name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (empty($phone))    $errors[] = 'Phone number is required.';

    if (empty($errors)) {
        $conn = getDBConnection();
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors[] = 'This email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, 'customer', ?)");
            $stmt->bind_param("ssss", $name, $email, $hash, $phone);
            if ($stmt->execute()) {
                setFlash('success', 'Account created! Please log in.');
                redirect('login.php');
            } else {
                $errors[] = 'Registration failed. Please try again.';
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
  <title>Customer Registration - DrivePro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'config/navbar.php'; ?>

<div class="form-page">
  <div class="container">
    <div class="form-card fade-in-up" style="max-width:520px;">
      <div class="text-center mb-4">
        <div style="width:60px;height:60px;background:rgba(201,168,76,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
          <i class="fas fa-user" style="font-size:1.4rem;color:var(--accent)"></i>
        </div>
        <h2 class="form-card-title">Create Account</h2>
        <p class="form-card-subtitle">Register as a customer to start renting</p>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert-custom alert-danger-custom mb-3">
          <div>
            <i class="fas fa-circle-exclamation me-2"></i>
            <?php foreach ($errors as $e): ?><div><?= sanitize($e) ?></div><?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <form method="POST" action="register_customer.php" data-validate>
        <div class="mb-3">
          <label class="form-label-custom">Full Name</label>
          <div class="form-icon-wrap">
            <i class="fas fa-user"></i>
            <input type="text" name="name" class="form-control-custom" placeholder="John Doe" required
                   value="<?= sanitize($_POST['name'] ?? '') ?>">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label-custom">Email Address</label>
          <div class="form-icon-wrap">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" class="form-control-custom" placeholder="you@example.com" required
                   value="<?= sanitize($_POST['email'] ?? '') ?>">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label-custom">Phone Number</label>
          <div class="form-icon-wrap">
            <i class="fas fa-phone"></i>
            <input type="tel" name="phone" class="form-control-custom" placeholder="+91 98765 43210" required
                   value="<?= sanitize($_POST['phone'] ?? '') ?>">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label-custom">Password</label>
          <div class="form-icon-wrap" style="position:relative;">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" id="pwdInput" class="form-control-custom" placeholder="Min. 8 characters" required>
            <button type="button" data-toggle-password="#pwdInput"
                    style="position:absolute;right:0.9rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-light);cursor:pointer;padding:0;">
              <i class="fa fa-eye"></i>
            </button>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label-custom">Confirm Password</label>
          <div class="form-icon-wrap">
            <i class="fas fa-lock"></i>
            <input type="password" name="confirm_password" class="form-control-custom" placeholder="Repeat password" required>
          </div>
        </div>
        <button type="submit" class="btn-primary-gold w-100 justify-content-center" style="font-size:0.95rem;padding:0.75rem;">
          <i class="fas fa-user-plus me-2"></i>Create Account
        </button>
      </form>

      <div class="form-divider">or</div>

      <div class="text-center" style="font-size:0.85rem;color:var(--text-light);">
        Already have an account? <a href="login.php" style="color:var(--accent);font-weight:600;">Sign In</a>
        &nbsp;|&nbsp;
        <a href="register_agency.php" style="color:var(--accent);font-weight:600;">Register as Agency</a>
      </div>
    </div>
  </div>
</div>

<?php include 'config/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
