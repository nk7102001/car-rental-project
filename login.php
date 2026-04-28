<?php
require_once 'config/database.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isRole('agency')) redirect('agency_dashboard.php');
    else redirect('available_cars.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['email']   = $user['email'];

            setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            if ($user['role'] === 'agency') {
                redirect('agency_dashboard.php');
            } else {
                redirect('available_cars.php');
            }
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - DrivePro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'config/navbar.php'; ?>

<div class="form-page">
  <div class="container">
    <div class="form-card fade-in-up">
      <div class="text-center mb-4">
        <div style="width:60px;height:60px;background:rgba(201,168,76,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
          <i class="fas fa-car-side" style="font-size:1.5rem;color:var(--accent)"></i>
        </div>
        <h2 class="form-card-title">Welcome Back</h2>
        <p class="form-card-subtitle">Sign in to your DrivePro account</p>
      </div>

      <?php if ($error): ?>
        <div class="alert-custom alert-danger-custom" data-auto-dismiss>
          <i class="fas fa-circle-exclamation"></i><?= sanitize($error) ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php" data-validate>
        <div class="mb-3">
          <label class="form-label-custom">Email Address</label>
          <div class="form-icon-wrap">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" class="form-control-custom" placeholder="you@example.com" required
                   value="<?= sanitize($_POST['email'] ?? '') ?>">
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label-custom">Password</label>
          <div class="form-icon-wrap" style="position:relative;">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" id="passwordInput" class="form-control-custom" placeholder="Your password" required>
            <button type="button" data-toggle-password="#passwordInput"
                    style="position:absolute;right:0.9rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-light);cursor:pointer;padding:0;">
            </button>
          </div>
        </div>
        <button type="submit" class="btn-primary-gold w-100 justify-content-center" style="font-size:0.95rem;padding:0.75rem;">
          <i class="fas fa-sign-in-alt me-2"></i>Sign In
        </button>
      </form>

      <div class="form-divider">or</div>

      <div class="text-center" style="font-size:0.85rem;color:var(--text-light);">
        Don't have an account?
        <a href="register_customer.php" style="color:var(--accent);font-weight:600;">Register as Customer</a>
        or
        <a href="register_agency.php" style="color:var(--accent);font-weight:600;">Register Agency</a>
      </div>

      <!-- Demo credentials hint -->
      <div style="margin-top:1.5rem;padding:1rem;background:var(--surface);border-radius:var(--radius-sm);border:1px solid var(--border);">
        <p style="font-size:0.75rem;font-weight:600;color:var(--text-mid);margin-bottom:0.5rem;text-transform:uppercase;letter-spacing:0.5px;">Demo Credentials</p>
        <p style="font-size:0.78rem;color:var(--text-light);margin-bottom:0.2rem;"><strong>Agency:</strong> agency@driveeasy.com / password</p>
        <p style="font-size:0.78rem;color:var(--text-light);margin:0;"><strong>Customer:</strong> rahul@email.com / password</p>
      </div>
    </div>
  </div>
</div>

<?php include 'config/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
