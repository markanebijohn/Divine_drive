<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | Divine Drive</title>

  <!-- Bootstrap -->
  <link href="asset/css/bootstrap.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <!-- App Styles -->
  <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

<!-- Navbar -->
<?php include 'include/navbar.php'; ?>

<main class="container home-main">

  <!-- Verse of the Day -->
  <section class="home-section">
    <div class="card card-accent card-background verse-card shadow-sm p-4">
      <div class="overlay"></div>
      <div class="card-content">
        <span class="badge badge-accent mb-2">Verse of the Day</span>
        <h5 class="fw-semibold">“The Lord is my strength and my shield.”</h5>
        <p class="mb-2">— Psalm 28:7</p>

        <div class="action-buttons mt-3">
          <i class="bi bi-heart" title="Like"></i>
          <i class="bi bi-bookmark" title="Bookmark"></i>
          <i class="bi bi-share" title="Share"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- Quote of the Day -->
  <section class="home-section">
    <div class="card card-accent card-background quote-card shadow-sm p-4">
      <div class="overlay"></div>
      <div class="card-content">
        <span class="badge badge-accent mb-2">Quote of the Day</span>
        <h5 class="fw-semibold">“Prayer does not change God, but it changes the one who prays.”</h5>
        <p class="mb-2">— Søren Kierkegaard</p>

        <div class="action-buttons mt-3">
          <i class="bi bi-heart" title="Like"></i>
          <i class="bi bi-bookmark" title="Bookmark"></i>
          <i class="bi bi-share" title="Share"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- Daily Devotion -->
  <section class="home-section">
    <div class="card shadow-sm p-4 bg-white text-dark">
      <h6 class="fw-bold mb-2">Today’s Devotion</h6>
      <p class="text-muted">
        God’s strength is made perfect in our weakness. Even when we feel empty, He remains our source...
      </p>
      <a href="#" class="fw-semibold text-accent text-decoration-none">
        Continue Reading
      </a>
    </div>
  </section>

  <!-- Mood Check-in -->
  <section class="home-section">
    <div class="card shadow-sm p-4 bg-white text-dark">
      <h6 class="fw-bold mb-3">How are you feeling today?</h6>
      <div class="d-flex flex-wrap gap-2">
        <span class="badge rounded-pill bg-light text-dark border">Angry</span>
        <span class="badge rounded-pill bg-light text-dark border">Anxious</span>
        <span class="badge rounded-pill bg-light text-dark border">Tired</span>
        <span class="badge rounded-pill bg-light text-dark border">Grateful</span>
        <span class="badge rounded-pill bg-light text-dark border">Discouraged</span>
        <span class="badge rounded-pill bg-light text-dark border">Sad</span>
        <span class="badge rounded-pill bg-light text-dark border">Depressed</span>
      </div>
    </div>
  </section>

  <!-- Quick Actions -->
  <section class="home-section">
    <div class="row g-3">
      <div class="col-6">
        <div class="card shadow-sm p-3 text-center quick-action bg-white text-dark">
          <i class="bi bi-headphones"></i>
          <p class="mb-0 mt-2">Listen</p>
        </div>
      </div>
      <div class="col-6">
        <div class="card shadow-sm p-3 text-center quick-action bg-white text-dark">
          <i class="bi bi-book"></i>
          <p class="mb-0 mt-2">Read</p>
        </div>
      </div>
    </div>
  </section>

</main>

<!-- Sticky Audio Player -->
<!--<div class="sticky-player d-flex justify-content-between align-items-center">
  <strong>Now Playing:</strong> Walking by Faith
  <div>
    <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-skip-backward"></i></button>
    <button class="btn btn-sm btn-outline-dark mx-1"><i class="bi bi-play-fill"></i></button>
    <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-skip-forward"></i></button>
  </div>
</div>-->

<!-- Footer -->
<?php include 'include/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
