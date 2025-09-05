<?php 
// index.php
session_start();
include 'db.php'; 

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Moner Sontosti - NGO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <style>
    body {
      font-family: 'marinda', cursive;
      background: #f8f9fa;
      scroll-behavior: smooth;
    }
    /* Navbar */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 1020;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
      font-family: 'marinda', cursive;
    }
    .navbar-brand { font-weight: 700; letter-spacing: 1px; }
    .nav-link { font-weight: 500; }
    .nav-link.active { color: #28a745 !important; }
    /* Hero */
    .hero {
      background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), url("banner.jpg") no-repeat center/cover;
      height: 90vh;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }
    .hero h2 {
      font-size: 1.4rem;
      margin-top: 15px;
    }
    /* Sections */
    .section { padding: 70px 0; }
    /* Project Cards */
    .project-card {
      border: none;
      border-radius: 12px;
      overflow: hidden;
      transition: all 0.3s ease;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    .project-card:hover { transform: translateY(-6px); }
    .project-card img { height: 220px; object-fit: cover; }
    /* Work Gallery */
    .work-card { overflow: hidden; border-radius: 12px; }
    .work-card img {
      height: 220px; object-fit: cover;
      transition: transform 0.4s ease;
    }
    .work-card:hover img { transform: scale(1.1); }
    /* Team */
    .team-card {
      border: none; border-radius: 12px; overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }
    .team-card:hover { transform: translateY(-8px); }
    .team-card img { height: 250px; object-fit: cover; }
    .team-social a { margin: 0 5px; color: #555; font-size: 1.2rem; }
    .team-social a:hover { color: #198754; }
    /* Impact */
    .impact {
      background: linear-gradient(135deg, #198754, #28a745);
      color: white;
      padding: 40px 0;
    }
    .impact h3 { font-size: 2.5rem; font-weight: bold; }
    .impact i { display:block; font-size: 2.2rem; margin-bottom: 10px; }
    /* Footer */
    footer {
      background: #222; color: #bbb; padding: 40px 0 20px;
    }
    footer a { color: #bbb; text-decoration: none; }
    footer a:hover { color: white; }
    @media (max-width: 767px) {
      .hero h1 { font-size: 2rem; }
      .hero h2 { font-size: 1.1rem; }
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
<!-- Navbar Buttons -->
<div class="d-flex align-items-center">
  <!-- Sign-Up Button -->
  <a class="btn btn-outline-success me-2 px-4" href="signup.php">
    <i class="bi bi-person-plus me-1"></i> Sign Up
  </a>

  <!-- Login Button -->
  <a class="btn btn-outline-primary px-4" href="login.php">
    <i class="bi bi-box-arrow-in-right me-1"></i> Login
  </a>
</div>
      </div>
    </div>
  </div>
</nav>



<!-- Hero -->
<section class="hero">
  <div class="hero-content">
    <h1 data-aos="fade-up">Welcome to Moner Sontosti</h1>
    <h2 data-aos="fade-up" data-aos-delay="200">Together we can transform lives & spread smiles</h2>
    <a href="donate.php" class="btn btn-lg btn-success mt-3" data-aos="zoom-in" data-aos-delay="400"><i class="bi bi-gift-fill me-2 "></i> Donate Now</a>
    <a href="projects.php" class="btn btn-lg btn-outline-light mt-3 ms-2" data-aos="zoom-in" data-aos-delay="600"><i class="bi bi-diagram-3 me-2"></i> Our Projects</a>
  </div>
</section>

<!-- Impact Section -->
<section class="impact text-center">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <i class="bi bi-check-circle-fill"></i>
        <h3 class="counter" data-target="50">0</h3>
        <p>Projects Completed</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-people-fill"></i>
        <h3 class="counter" data-target="1000">0</h3>
        <p>Lives Impacted</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-person-hearts"></i>
        <h3 class="counter" data-target="100">0</h3>
        <p>Volunteers</p>
      </div>
    </div>
  </div>
</section>

<!-- Projects -->
<section class="section">
  <div class="container">
    <h2 class="text-center mb-5" data-aos="fade-up">Our Key Projects</h2>
    <div class="row g-4">
      <div class="col-md-4" data-aos="zoom-in">
        <div class="card project-card">
          <img src="project1.jpg">
          <div class="card-body">
            <h5><i class="bi bi-snow2 text-success me-2"></i> Winter Clothes Drive</h5>
            <p>Providing warm clothes to rural families during harsh winters.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="card project-card">
          <img src="project2.jpg">
          <div class="card-body">
            <h5><i class="bi bi-bag-heart-fill text-success me-2"></i> Cloth Support</h5>
            <p>Helping poor families with new clothes during festivals like Durga Puja.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
        <div class="card project-card">
          <img src="project3.jpg">
          <div class="card-body">
            <h5><i class="bi bi-egg-fried text-success me-2"></i> Mid-day Meals</h5>
            <p>Partnering with local ashrams to provide nutritious meals to children.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Our Work -->
<section class="section bg-light py-5">
  <div class="container">
    <h2 class="text-center mb-5" data-aos="fade-up">Our Recent Activities</h2>
    <div class="row g-4">
      <?php
      $sql = "SELECT * FROM activities ORDER BY activity_date DESC LIMIT 6";
      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          $title = htmlspecialchars($row['title']);
          $image = htmlspecialchars($row['image']);
          $date = date("F Y", strtotime($row['activity_date']));
          
          // Debug: check image path
          // echo "uploads/activities/$image<br>";

          echo '
          <div class="col-md-4 col-sm-6" data-aos="fade-up">
            <div class="work-card position-relative shadow-sm rounded overflow-hidden">
              <img src="uploads/activities/' . $image . '" class="w-100 rounded" alt="' . $title . '">
              <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center text-white p-3">
                <h5 class="text-center">' . $title . '</h5>
                <p class="small">' . $date . '</p>
              </div>
            </div>
          </div>';
        }
      } else {
        echo "<p class='text-center'>No activities yet.</p>";
      }
      ?>
    </div>
  </div>

<!-- Team -->
<section class="section">
  <div class="container text-center">
    <h2 class="mb-5" data-aos="fade-up">Meet Our Team</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-md-3 col-sm-6" data-aos="flip-left">
        <div class="team-card">
          <img src="people.png">
          <div class="card-body">
            <h5>Prof. Tapan Kumar Sinha</h5>
            <p class="text-muted">Founder & Chief Advisor</p>
            <div class="team-social">
              <a href="#"><i class="bi bi-facebook"></i></a>
              <a href="#"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6" data-aos="flip-left" data-aos-delay="200">
        <div class="team-card">
          <img src="people.png">
          <div class="card-body">
            <h5>Amalendu Panja</h5>
            <p class="text-muted">President</p>
            <div class="team-social">
              <a href="#"><i class="bi bi-facebook"></i></a>
              <a href="#"><i class="bi bi-envelope"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6" data-aos="flip-left" data-aos-delay="400">
        <div class="team-card">
          <img src="people.png">
          <div class="card-body">
            <h5>Jayanta Kumar Bhowmick</h5>
            <p class="text-muted">Editor</p>
            <div class="team-social">
              <a href="#"><i class="bi bi-twitter"></i></a>
              <a href="#"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6" data-aos="flip-left" data-aos-delay="600">
        <div class="team-card">
          <img src="people.png">
          <div class="card-body">
            <h5>Sneha Mukherjee</h5>
            <p class="text-muted">Treasurer</p>
            <div class="team-social">
              <a href="#"><i class="bi bi-instagram"></i></a>
              <a href="#"><i class="bi bi-envelope"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Contact CTA -->
<section class="section bg-success text-white text-center" data-aos="zoom-in">
  <div class="container">
    <h2>Join Hands With Us</h2>
    <p class="mt-3">Become a part of our mission. Support, Volunteer, or Partner with us.</p>
    <a href="contact.php" class="btn btn-light mt-3">Contact Us</a>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-3">
        <h5>About</h5>
        <p>Moner Sontosti is a non-profit & non-governmental organization working towards empowering underprivileged communities through education, healthcare and sustainable development.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="about.php"><i class="bi bi-chevron-right me-1"></i> About Us</a></li>
          <li><a href="projects.php"><i class="bi bi-chevron-right me-1"></i> Projects</a></li>
          <li><a href="donate.php"><i class="bi bi-chevron-right me-1"></i> Donate</a></li>
          <li><a href="contact.php"><i class="bi bi-chevron-right me-1"></i> Contact</a></li>
        </ul>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Follow Us</h5>
        <a href="https://www.facebook.com/monersontusti/reviews?locale=ro_RO"><i class="bi bi-facebook fs-4 me-3"></i></a>
        <a href="#"><i class="bi bi-twitter fs-4 me-3"></i></a>
        <a href="#"><i class="bi bi-instagram fs-4 me-3"></i></a>
        <a href="#"><i class="bi bi-linkedin fs-4"></i></a>
      </div>
     </div>
    <hr class="border-secondary">
        <p><a href="#"><i class="bi bi-facebook fs-4 me-3"></i></a>..Made by Swattick Bhowmick ..<a href="#"><i class="bi bi-instagram fs-4 me-3"></i></a></p>

    <p class="text-center">&copy; <?php echo date("Y"); ?> Moner Sontosti NGO. All Rights Reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    document.querySelectorAll('.work-card').forEach(card => {
    const overlay = card.querySelector('.overlay');
    card.addEventListener('mouseenter', () => overlay.style.opacity = '1');
    card.addEventListener('mouseleave', () => overlay.style.opacity = '0');
  });
  AOS.init({ duration: 1000, once: true });
  // Counter Animation
  const counters = document.querySelectorAll('.counter');
  const speed = 200;
  counters.forEach(counter => {
    const animate = () => {
      const target = +counter.getAttribute('data-target');
      const count = +counter.innerText;
      const increment = Math.ceil(target / speed);
      if (count < target) {
        counter.innerText = count + increment;
        setTimeout(animate, 20);
      } else {
        counter.innerText = target.toLocaleString();
      }
    };
    const observer = new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) {
        animate();
        observer.unobserve(counter);
      }
    }, { threshold: 0.5 });
    observer.observe(counter);
  });
</script>
</body>
</html>

