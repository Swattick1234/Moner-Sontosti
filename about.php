<?php
// about.php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Moner Sontosti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    body {
      font-family: 'marinda', cursive;
      background: #f8f9fa;
      overflow-x: hidden;
    }

    /* Hero Section */
    /* Hero Section */
    .hero-section {
    height: 60vh;
    background: linear-gradient(rgba(25, 135, 84, 0.85), rgba(0, 0, 0, 0.7)),
                url("about.jpg") no-repeat center/cover;
    position: relative;
    overflow: hidden;
    }
    .hero-section h1, .hero-section p {
    position: relative;
    z-index: 2;
    }
    .hero-section::after {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.8));
    }
    .about-hero {
      background: url("about.jpg") no-repeat center/cover;
      height: 50vh;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
    }
    .about-hero::after {
      content: "";
      position: absolute;
      top:0; left:0; right:0; bottom:0;
      background: rgba(0,0,0,0.55);
    }
    .about-hero h1 {
      font-size: 3rem;
      font-weight: bold;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
      position: relative;
      z-index: 2;
      animation: fadeInDown 1.5s ease;
    }

    /* Section Titles */
    .section-title {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 40px;
      text-align: center;
      color: #333;
      animation: fadeInUp 1s ease;
    }

    /* Cards */
    .about-card {
      background: #fff;
      border-radius: 16px;
      padding: 25px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: all 0.4s ease;
      height: 100%;
      animation: fadeInUp 1.2s ease;
    }
    .about-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }

    /* Team Cards */
    .team-card {
      text-align: center;
      background: #fff;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: all 0.4s ease;
      animation: zoomIn 1.3s ease;
    }
    .team-card img {
      border-radius: 50%;
      width: 120px;
      height: 120px;
      object-fit: cover;
      margin-bottom: 15px;
      transition: transform 0.3s ease;
    }
    .team-card:hover img {
      transform: rotate(5deg) scale(1.05);
    }
    .team-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }

    /* Animations */
    @keyframes fadeInDown { 
      from { opacity:0; transform:translateY(-50px);} 
      to { opacity:1; transform:translateY(0);} 
    }
    @keyframes fadeInUp { 
      from { opacity:0; transform:translateY(50px);} 
      to { opacity:1; transform:translateY(0);} 
    }
    @keyframes zoomIn { 
      from { opacity:0; transform:scale(0.8);} 
      to { opacity:1; transform:scale(1);} 
    }

    footer {
      background: #111;
      color: #bbb;
      padding: 20px 0;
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
        <a class="btn btn-success text-white px-3 me-2" href="donate.php">
          <i class="bi bi-currency-rupee me-1"></i> Donate
        </a>
        <a class="btn btn-outline-light px-3" href="login.php">
          <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </a>
      </div>
    </div>
  </div>
</nav>
<!-- Hero Section -->
<!-- Hero Section -->
<section class="hero-section d-flex align-items-center text-white text-center">
  <div class="container position-relative">
    <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">
      About Moner Sontosti
    </h1>
    <p class="lead animate__animated animate__fadeInUp">
      Empowering communities through education, healthcare, and opportunities
    </p>
  </div>
</section>

<!-- Mission & Vision -->
<section class="py-5">
  <div class="container">
    <h2 class="section-title">Our Mission & Vision</h2>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="about-card">
          <h4>Our Mission</h4>
          <p>We are dedicated to uplifting underprivileged communities by providing education, healthcare, and livelihood opportunities. Our mission is to create a society where every individual has access to basic needs and dignity of life.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="about-card">
          <h4>Our Vision</h4>
          <p>Our vision is to build a self-sustaining society where equality and opportunities are accessible to all. We aim to empower individuals through collective efforts and create lasting social impact.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- What We Do -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title">What We Do</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="about-card text-center">
          <h5>Education Support</h5>
          <p>We provide learning materials, scholarships, and guidance to children in need to ensure access to quality education.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="about-card text-center">
          <h5>Healthcare</h5>
          <p>We organize free medical camps, awareness drives, and provide medicines to improve the well-being of marginalized communities.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="about-card text-center">
          <h5>Women Empowerment</h5>
          <p>We support women with skill development programs, self-help groups, and entrepreneurship opportunities.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Team -->
<section class="py-5">
  <div class="container">
    <h2 class="section-title">Meet Our Team</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-md-3">
        <div class="team-card">
          <img src="people.png" alt="Founder">
          <h5>Professor. Tapan Kumar Sinha</h5>
          <p>Founder & Director</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="team-card">
          <img src="people.png" alt="Coordinator">
          <h5>Amalendu Panja</h5>
          <p>Program Coordinator</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="team-card">
          <img src="people.png" alt="Volunteer Head">
          <h5>Jayanta Kumar Bhowmick</h5>
          <p>Volunteer Head</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="text-center">
  <div class="container">
    <p>&copy; <?php echo date("Y"); ?> Moner Sontosti NGO. All Rights Reserved.</p><hr>
    
    <p><a href="#"><i class="bi bi-facebook fs-4 me-3"></i></a>..Made by Swattick Bhowmick ..<a href="#"><i class="bi bi-instagram fs-4 me-3"></i></a></p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
