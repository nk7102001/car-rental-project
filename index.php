<?php
require_once 'config/database.php';

$conn = getDBConnection();

// Get total car count and agency count for stats
$totalCars = $conn->query("SELECT COUNT(*) as cnt FROM cars")->fetch_assoc()['cnt'];
$totalAgencies = $conn->query("SELECT COUNT(*) as cnt FROM users WHERE role='agency'")->fetch_assoc()['cnt'];
$totalBookings = $conn->query("SELECT COUNT(*) as cnt FROM bookings")->fetch_assoc()['cnt'];

// Get featured cars (latest 3)
$featured = $conn->query("SELECT c.*, u.name as agency_name FROM cars c JOIN users u ON c.agency_id = u.id ORDER BY c.created_at DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DrivePro — Premium Car Rental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<?php include 'config/navbar.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6" style="position:relative;z-index:1;">
        <div class="hero-badge"><i class="fas fa-star me-1"></i>Premium Car Rental Platform</div>
        <h1 class="hero-title fade-in-up">
          Drive in Style,<br>
          Travel with <span class="gold">Confidence</span>
        </h1>
        <p class="hero-subtitle fade-in-up delay-1">
          Browse hundreds of premium vehicles from verified rental agencies. Affordable rates, seamless booking, unforgettable journeys.
        </p>
        <div class="d-flex gap-2 fade-in-up delay-2 flex-nowrap ">
          <a href="available_cars.php" class="btn-primary-gold" style="font-size:0.8rem;padding:0.6rem 1.3rem;">
            <i class="fas fa-search me-2"></i>Browse Cars
          </a>
          <?php if (!isLoggedIn()): ?>
          <a href="register_customer.php" class="btn-outline-dark-custom" style="border-color:rgba(255,255,255,0.3);color:rgba(255,255,255,0.8);font-size:0.8rem;padding:0.6rem 1.3rem;">
            <i class="fas fa-user-plus me-2"></i>Register Free
          </a>
          <?php endif; ?>
        </div>
        <div class="hero-stats fade-in-up delay-3">
          <div class="stat-item">
            <div class="stat-number"><?= $totalCars ?>+</div>
            <div class="stat-label">Cars Listed</div>
          </div>
          <div class="stat-item">
            <div class="stat-number"><?= $totalAgencies ?>+</div>
            <div class="stat-label">Agencies</div>
          </div>
          <div class="stat-item">
            <div class="stat-number"><?= $totalBookings ?>+</div>
            <div class="stat-label">Bookings</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 hero-icon-wrap">
  <img src="assets/images/car.png" 
       alt="Luxury Car" 
       style="width:100%;
              max-width:520px;
              filter:drop-shadow(0 30px 50px rgba(0,0,0,0.5));
              animation:floatCar 4s ease-in-out infinite;">
</div>
    </div>
  </div>
</section>

<!-- Features -->
<section class="section-py" style="background:#fff;">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Why DrivePro</span>
      <h2 class="section-title">The Smartest Way to Rent a Car</h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4">
      <?php
      $features = [
        ['icon'=>'fas fa-shield-halved','title'=>'Verified Agencies','desc'=>'All rental agencies are registered and verified on our platform for your safety.'],
        ['icon'=>'fas fa-tags','title'=>'Best Prices','desc'=>'Transparent pricing with no hidden fees. Compare rates and pick what suits you.'],
        ['icon'=>'fas fa-bolt','title'=>'Instant Booking','desc'=>'Book your vehicle in minutes. Simple form, instant confirmation.'],
        ['icon'=>'fas fa-headset','title'=>'24/7 Support','desc'=>'Our customer support team is always available to assist you.'],
      ];
      foreach ($features as $f): ?>
      <div class="col-md-6 col-lg-3">
        <div style="padding:1.8rem;border:1px solid var(--border);border-radius:var(--radius);height:100%;transition:all 0.3s;background:var(--surface);"
             onmouseover="this.style.borderColor='var(--accent)';this.style.boxShadow='var(--shadow-md)'"
             onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
          <div style="width:52px;height:52px;background:rgba(201,168,76,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:1.2rem;">
            <i class="<?= $f['icon'] ?>" style="font-size:1.3rem;color:var(--accent)"></i>
          </div>
          <h5 style="font-family:'Playfair Display',serif;font-size:1.05rem;margin-bottom:0.5rem;"><?= $f['title'] ?></h5>
          <p style="font-size:0.85rem;color:var(--text-light);margin:0;"><?= $f['desc'] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Cars -->
<?php if ($featured->num_rows > 0): ?>
<section class="section-py">
  <div class="container">
    <div class="row align-items-end mb-4">
      <div class="col">
        <span class="section-label">Hand-picked</span>
        <h2 class="section-title">Featured Cars</h2>
        <div class="section-divider"></div>
      </div>
      <div class="col-auto">
        <a href="available_cars.php" class="btn-primary-gold">View All <i class="fas fa-arrow-right ms-1"></i></a>
      </div>
    </div>
    <div class="row g-4">
      <?php while ($car = $featured->fetch_assoc()): ?>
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
              <div class="spec-item"><i class="fas fa-users"></i><?= $car['seating_capacity'] ?> Seats</div>
              <div class="spec-item"><i class="fas fa-building"></i><?= sanitize($car['agency_name']) ?></div>
            </div>
            <div class="car-price">
              <span class="price-amount">₹<?= number_format($car['rent_per_day'], 0) ?></span>
              <span class="price-unit">/ day</span>
            </div>
            <a href="available_cars.php" class="btn-primary-gold w-100 justify-content-center">
              <i class="fas fa-key me-2"></i>Rent This Car
            </a>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA -->
<?php if (!isLoggedIn()): ?>
<section class="section-py" style="background:var(--primary);">
  <div class="container text-center">
    <span class="section-label">Get Started Today</span>
    <h2 style="font-family:'Playfair Display',serif;color:#fff;font-size:2.2rem;margin-bottom:1rem;">Ready to Hit the Road?</h2>
    <p style="color:rgba(255,255,255,0.55);max-width:500px;margin:0 auto 2rem;font-size:0.95rem;">Join thousands of customers enjoying seamless car rentals across India.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="register_customer.php" class="btn-primary-gold" style="font-size:0.95rem;padding:0.75rem 2.2rem;">
        <i class="fas fa-user-plus me-2"></i>Register as Customer
      </a>
      <a href="register_agency.php" style="background:transparent;border:1.5px solid rgba(255,255,255,0.3);color:rgba(255,255,255,0.8);font-weight:600;font-size:0.95rem;padding:0.75rem 2.2rem;border-radius:var(--radius-sm);display:inline-flex;align-items:center;gap:0.5rem;transition:all 0.3s;"
         onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
        <i class="fas fa-building me-2"></i>Register Agency
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include 'config/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
