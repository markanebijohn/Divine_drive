<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand text-center" href="#">
      <img src="asset/images/bg.png" alt="Divine Drive Logo" class="brand-logo">
      <span class="brand-text d-block">Divine Drive</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>" href="index.php">
            Home
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $currentPage == 'features.php' ? 'active' : '' ?>" href="features.php">
            Features
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $currentPage == 'about.php' ? 'active' : '' ?>" href="about.php">
            About
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $currentPage == 'contact.php' ? 'active' : '' ?>" href="contact.php">
            Contact
          </a>
        </li>

        <li class="nav-item">
          <a class="btn btn-accent ms-lg-3" href="index.php">
            Get Started
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>
