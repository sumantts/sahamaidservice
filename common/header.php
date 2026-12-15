<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <?php
    // Set fallback defaults in case a page doesn't define them
    $seoTitle       = 'Saha Enterprise';
    $seoDescription = 'We are providing reliable made and verify all documents properly with local agent . And also our replacement police is too easy and quickly.';
    $seoCanonical   = 'https://sahaservices.in' . strtok($_SERVER['REQUEST_URI'], '?');
    $seoRobots      = 'index';
    $seoImage       = 'https://sahaservices.in/assets/img/logo.png';
  ?>
    <!-- Primary Meta Tags -->
    <title><?= htmlspecialchars($seoTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($seoDescription) ?>">
    <meta name="robots" content="<?= htmlspecialchars($seoRobots) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($seoCanonical) ?>">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($seoCanonical) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($seoTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($seoDescription) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($seoImage) ?>">

    <!-- Twitter / X Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($seoTitle) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($seoDescription) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($seoImage) ?>">
  
  

  <!-- Favicons -->
  <link href="assets/img/<?=$logo?>" rel="icon">
  <link href="assets/img/<?=$logo?>" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top header-scrolled" <?php if($p != 'home'){?>style="background: rgba(40, 58, 90, 0.9)"<?php } ?>>
    <div class="container d-flex align-items-center">

      <!-- <h1 class="logo me-auto"><a href="?p=home"><?=$logo_text?></a></h1> -->
      <!-- Uncomment below if you prefer to use an image logo -->
      <a href="index.php" class="logo me-auto"><img src="assets/img/<?=$logo?>" alt="" class="img-fluid" style="margin-top:-10px;"></a>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto <?php if($p == 'home'){?> active <?php } ?>" href="?p=home">Home</a></li>
          <li><a class="nav-link scrollto <?php if($p == 'about'){?> active <?php } ?>" href="?p=about">About</a></li>
          <li><a class="nav-link scrollto <?php if($p == 'services'){?> active <?php } ?>" href="?p=services">Services</a></li>
          <li><a class="nav-link scrollto <?php if($p == 'portfolio'){?> active <?php } ?>" href="?p=portfolio">Portfolio</a></li>
          <li><a class="nav-link scrollto <?php if($p == 'workers'){?> active <?php } ?>" href="?p=workers">Workers</a></li>
          <li><a class="nav-link scrollto <?php if($p == 'customer-review'){?> active <?php } ?>" href="?p=customer-review">Customer Review</a></li>
          <li><a class="nav-link scrollto <?php if($p == 'book-now'){?> active <?php } ?>" href="?p=book-now">Book Now</a></li>

          <!--<li class="dropdown"><a href="#"><span>Drop Down</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="#">Drop Down 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Drop Down</span> <i class="bi bi-chevron-right"></i></a>
                <ul>
                  <li><a href="#">Deep Drop Down 1</a></li>
                  <li><a href="#">Deep Drop Down 2</a></li>
                  <li><a href="#">Deep Drop Down 3</a></li>
                  <li><a href="#">Deep Drop Down 4</a></li>
                  <li><a href="#">Deep Drop Down 5</a></li>
                </ul>
              </li>
              <li><a href="#">Drop Down 2</a></li>
              <li><a href="#">Drop Down 3</a></li>
              <li><a href="#">Drop Down 4</a></li>
            </ul>
          </li> -->
          <li><a class="nav-link scrollto <?php if($p == 'write-review'){?> active <?php } ?>" href="?p=write-review">Write a Review</a></li>
          <li><a class="getstarted scrollto" href="./administrators">Login</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header>