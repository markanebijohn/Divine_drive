<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Divine Drive | Christian Devotional</title>
  <!-- Bootstrap CSS -->
  <link href="asset/css/bootstrap.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

  <!-- Navbar -->
  <?php include 'include/navbar.php'; ?>

  <!-- Hero -->
  <section class="hero text-center">
    <div class="container">
      <h1 class="display-5 fw-bold mb-4">Daily Strength for Your <span>Spiritual Walk</span></h1>
      <p class="lead mb-5">Divine Drive is a Christian devotional platform designed to inspire consistency, faith, and spiritual growth—one day at a time.</p>
      <a href="#" class="btn btn-accent btn-lg me-3">Start Your Journey</a>
      <a href="#features" class="btn btn-outline-light btn-lg">Learn More</a>
    </div>
  </section>

  <!-- Features -->
  <section id="features">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Why Divine Drive?</h2>
        <p class="text-muted">A devotional experience built for modern believers</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4 text-center">
          <div class="feature-icon mb-3"><i class="bi bi-heart-pulse"></i></div>
          <h5 class="fw-semibold">Spiritual First-Aid</h5>
          <p class="text-muted">Receive scriptures and devotionals tailored to how you feel.</p>
        </div>
        <div class="col-md-4 text-center">
          <div class="feature-icon mb-3"><i class="bi bi-calendar-check"></i></div>
          <h5 class="fw-semibold">Daily Consistency</h5>
          <p class="text-muted">Track your prayer life and devotional streaks with ease.</p>
        </div>
        <div class="col-md-4 text-center">
          <div class="feature-icon mb-3"><i class="bi bi-headphones"></i></div>
          <h5 class="fw-semibold">Audio & Reading</h5>
          <p class="text-muted">Listen to sermons or read devotionals anytime, anywhere.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="bg-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
          <h3 class="fw-bold">Built for Growth in Faith</h3>
          <p class="text-muted">Divine Drive was created to remove distractions and help believers stay rooted in God’s Word through simple, focused devotionals.</p>
        </div>
        <div class="col-md-6 text-center">
          <i class="bi bi-book-half" style="font-size:6rem; color:var(--accent);"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'include/footer.php'; ?>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
