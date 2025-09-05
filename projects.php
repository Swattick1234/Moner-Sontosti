<?php
// projects.php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Projects - Moner Sontosti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    body {
      font-family: 'marinda', cursive;
      background: #f8f9fa;
    }
    .projects-hero {
      background: url("projects-banner.jpg") no-repeat center/cover;
      height: 40vh;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .projects-hero h1 {
      font-size: 2.5rem;
      font-weight: bold;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
    }
    .project-card {
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      height: 100%;
    }
    .project-card:hover {
      transform: translateY(-5px);
    }
    .project-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .project-card .card-body {
      padding: 20px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="bi bi-heart-fill text-success me-2"></i> Moner Sontosti
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ngoNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="ngoNavbar">
      <!-- Left Nav Items -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="index.php"><i class="bi bi-house-door me-1"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php"><i class="bi bi-people me-1"></i> About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="projects.php"><i class="bi bi-lightbulb me-1"></i> Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="gallery.php"><i class="bi bi-envelope me-1"></i> Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php"><i class="bi bi-envelope me-1"></i> Contact</a></li>
      </ul>

      <!-- Right Side Buttons -->
      <div class="d-flex">
        <!-- <a class="btn btn-success text-white px-3 me-2" href="donate.php">
          <i class="bi bi-currency-rupee me-1"></i> Donate
        </a> -->
        <a class="btn btn-outline-light px-3" href="login.php">
          <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="projects-hero">
  <div>
    <h1>Our Projects</h1>
  </div>
</section>

<!-- Projects Section -->
<section class="section bg-light">
  <div class="container">
    <h2 class="text-center">Our Projects</h2>
    <div class="row mt-4">
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="project1.jpg" class="card-img-top" alt="Project 1">
          <div class="card-body">
            <h5 class="card-title">Winter clothes for All</h5>
            <p class="card-text">Providing Winter clothes distribution ceremony in rural areas.</p>
            <a href="projects.php" class="btn btn-outline-primary btn-sm">Read More</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="project2.jpg" class="card-img-top" alt="Project 2">
          <div class="card-body">
            <h5 class="card-title">Cloth Support</h5>
            <p class="card-text">We also offer clothes to poor people during India's biggest festival @Durga Puja.</p>
            <a href="projects.php" class="btn btn-outline-primary btn-sm">Read More</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="project3.jpg" class="card-img-top" alt="Project 3">
          <div class="card-body">
            <h5 class="card-title">Mid-day lunch</h5>
            <p class="card-text">A joint initiative of Anand Ashram and Mind Satisfaction for underprivileged children.</p>
            <a href="projects.php" class="btn btn-outline-primary btn-sm">Read More</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
  <p>&copy; <?php echo date("Y"); ?> Moner Sontosti NGO. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
