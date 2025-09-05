<?php
// donate.php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Donate - Moner Sontosti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'marinda', cursive;
      background: #f5f7fa;
      overflow-x: hidden;
    }
    /* Hero */
    .donate-hero {
      position: relative;
      height: 65vh;
      background: url("banner.jpg") no-repeat center/cover;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
    }
    .donate-hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.55);
    }
    .donate-hero .content {
      position: relative;
      z-index: 2;
    }
    .donate-hero h1 {
      font-size: 3rem;
      font-weight: 700;
      animation: fadeInDown 1s ease-in-out;
    }
    .donate-hero p {
      font-size: 1.2rem;
      margin-top: 10px;
      animation: fadeInUp 1.2s ease-in-out;
    }
    @keyframes fadeInDown { from {opacity:0; transform:translateY(-40px);} to {opacity:1; transform:translateY(0);} }
    @keyframes fadeInUp { from {opacity:0; transform:translateY(40px);} to {opacity:1; transform:translateY(0);} }

    /* Cards */
    .donate-card {
      backdrop-filter: blur(12px);
      background: rgba(255,255,255,0.8);
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }
    .donate-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    }
    .donate-card h4 {
      font-weight: 600;
      margin-bottom: 15px;
    }
    .qr-code img {
      max-width: 180px;
      border-radius: 12px;
    }

    /* Impact Section */
    .impact {
      background: linear-gradient(135deg,#198754,#28a745);
      color: white;
      padding: 10px 0;
    }
    .impact h3 {
      font-size: 2.5rem;
      font-weight: bold;
    }
    .impact p {
      margin: 0;
      font-size: 1.1rem;
    }

    /* Footer */
    footer {
      background: #111;
      color: #bbb;
      padding: 25px 0;
    }
    footer p { margin: 0; }

    /* Responsive */
    @media(max-width:768px){
      .donate-hero h1 { font-size: 2rem; }
      .donate-hero p { font-size: 1rem; }
      .qr-code img { max-width: 140px; }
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
<!-- Hero -->
<section class="donate-hero">
  <div class="content">
    <h1>Your Donation Can Change Lives ❤️</h1>
    <p>Every contribution empowers education, healthcare, and hope.</p>
    <a href="#support" class="btn btn-lg btn-warning mt-3">Donate Now</a>
  </div>
</section>
<!-- Impact Section -->
<!-- Impact Section -->
<section class="impact text-center">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-3">
        <h3 class="counter" data-target="50">0</h3>
        <p>Projects Completed</p>
      </div>
      <div class="col-md-3">
        <h3 class="counter" data-target="10000">0</h3>
        <p>Lives Impacted</p>
      </div>
      <div class="col-md-3">
        <h3 class="counter" data-target="200">0</h3>
        <p>Volunteers</p>
      </div>
      <div class="col-md-3">
        <h3 class="counter plus" data-target="1500">0</h3>
        <p>People Donated</p>
      </div>
    </div>
  </div>
</section>


<!-- Donation Details -->
<section id="support" class="py-5">
  <div class="container">
    <h2 class="text-center mb-5">Ways to Support Us</h2>
    <div class="row g-4 justify-content-center">

      <!-- Bank -->
      <div class="col-lg-6 col-md-10">
        <div class="donate-card p-4 h-100">
          <h4><i class="bi bi-bank2 me-2"></i> Bank Account Details</h4>
          <p><strong>Bank Name:</strong> State Bank of India</p>
          <p><strong>Account Name:</strong> Moner Sontosti NGO</p>
          <p><strong>Account Number:</strong> 1234567890</p>
          <p><strong>IFSC Code:</strong> SBIN0001234</p>
          <p><strong>Branch:</strong> Kolkata Main Branch</p>
        </div>
      </div>

      <!-- UPI -->
      <div class="col-lg-4 col-md-8">
        <div class="donate-card p-4 text-center h-100">
          <h4><i class="bi bi-phone me-2"></i> Donate via UPI</h4>
          <div class="qr-code my-3">
            <img src="qr.png" alt="UPI QR Code" class="img-fluid shadow">
          </div>
          <p><strong>UPI ID:</strong> monersontosti@upi</p>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- Footer -->
<footer class="text-center">
  <div class="container">
    <p>&copy; <?php echo date("Y"); ?> Moner Sontosti NGO. All Rights Reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Counter animation
// Counter animation
const counters = document.querySelectorAll('.counter');
counters.forEach(counter => {
  counter.innerText = "0";
  const updateCounter = () => {
    const target = +counter.getAttribute('data-target');
    const c = +counter.innerText;
    const increment = target / 150;
    if (c < target) {
      counter.innerText = `${Math.ceil(c + increment)}`;
      setTimeout(updateCounter, 20);
    } else {
      // Add + sign only for counters with class "plus"
      counter.innerText = counter.classList.contains('plus') 
        ? target.toLocaleString() + "+" 
        : target.toLocaleString();
    }
  };
  updateCounter();
});
</script>
</body>
</html>
