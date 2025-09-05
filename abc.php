<?php 
// index.php
session_start(); 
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
      font-family: 'Segoe UI', sans-serif;
      background: #f8f9fa;
      scroll-behavior: smooth;
    }

    /* Navbar */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 1020;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .navbar-brand {
      font-weight: 700;
      font-size: 1.4rem;
      letter-spacing: .5px;
    }

    /* Hero Banner with gradient */
    .hero {
      height: 100vh;
      background: url("donate.jpg") no-repeat center/cover;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: "Moner Sontosti";
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 7rem;
      font-weight: 900;
      color: rgba(255,255,255,0.08);
      white-space: nowrap;
      z-index: 0;
    }
    .hero-content {
      position: relative;
      z-index: 2;
    }
    .hero h1 {
      font-size: 2.8rem;
      font-weight: bold;
    }
    .hero h2 {
      font-size: 1.4rem;
      margin-top: 1rem;
      font-weight: 400;
    }

    /* Sections */
    .section { padding: 70px 0; }

    /* Project Cards */
    .project-card {
      border: none;
      border-radius: 12px;
      overflow: hidden;
      transition: all 0.3s ease;
      box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    }
    .project-card:hover { transform: translateY(-6px); }
    .project-card img { height: 220px; object-fit: cover; }

    /* Work */
    .work-card {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }
    .work-card img {
      height: 220px; object-fit: cover;
      transition: transform 0.4s ease;
    }
    .work-card:hover img { transform: scale(1.1); }

    /* Team */
    .team-card {
      border: none; 
      border-radius: 12px; 
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }
    .team-card:hover { transform: translateY(-8px); }
    .team-card img { height: 250px; object-fit: cover; }

    /* Impact counters */
    .impact {
      background: linear-gradient(135deg, #198754, #28a745);
      color: white;
      padding: 50px 0;
    }
    .impact h3 { font-size: 2.5rem; font-weight: bold; }

    /* Footer */
    footer {
      background: #222; 
      color: #bbb; 
      padding: 40px 0 20px;
    }
    footer a { color: #bbb; text-decoration: none; }
    footer a:hover { color: white; }

    /* Responsive */
    @media (max-width: 767px) {
      .hero h1 { font-size: 2rem; }
      .hero h2 { font-size: 1rem; }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Moner Sontosti</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ngoNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="ngoNavbar">
      <ul class="navbar-nav ms-auto text-center w-100">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="projects.php">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="btn btn-success text-white px-3 ms-lg-3 mt-2 mt-lg-0" href="donate.php">Donate</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div class="hero-content">
    <h1 data-aos="fade-up">Welcome to Deulti Moner Sontosti</h1>
    <h2 data-aos="fade-up" data-aos-delay="200">Transforming Lives, Spreading Smiles</h2>
    <a href="donate.php" class="btn btn-lg btn-light mt-3" data-aos="zoom-in" data-aos-delay="400">Donate Now</a>
    <a href="projects.php" class="btn btn-lg btn-outline-light mt-3 ms-2" data-aos="zoom-in" data-aos-delay="600">Our Projects</a>
  </div>
</section>

<!-- Impact Section -->
<section class="impact text-center">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <h3 class="counter" data-target="50">0</h3>
        <p>Projects Completed</p>
      </div>
      <div class="col-md-4">
        <h3 class="counter" data-target="1000">0</h3>
        <p>Lives Impacted</p>
      </div>
      <div class="col-md-4">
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
          <img src="project1.jpg" class="w-100">
          <div class="card-body">
            <h5>Winter Clothes Drive</h5>
            <p>Providing warm clothes to rural families during harsh winters.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="card project-card">
          <img src="project2.jpg" class="w-100">
          <div class="card-body">
            <h5>Cloth Support</h5>
            <p>Helping poor families with new clothes during festivals like Durga Puja.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
        <div class="card project-card">
          <img src="project3.jpg" class="w-100">
          <div class="card-body">
            <h5>Mid-day Meals</h5>
            <p>Partnering with local ashrams to provide nutritious meals to children.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Work -->
<section class="section bg-light">
  <div class="container">
    <h2 class="text-center mb-5" data-aos="fade-up">Our Work in Action</h2>
    <div class="row g-4">
      <div class="col-md-4 col-sm-6" data-aos="fade-up"><div class="work-card"><img src="work.jpg" class="w-100"></div></div>
      <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100"><div class="work-card"><img src="work2.jpg" class="w-100"></div></div>
      <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="200"><div class="work-card"><img src="work3.jpg" class="w-100"></div></div>
      <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="300"><div class="work-card"><img src="work4.jpg" class="w-100"></div></div>
      <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="400"><div class="work-card"><img src="work5.jpg" class="w-100"></div></div>
      <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="500"><div class="work-card"><img src="work6.jpg" class="w-100"></div></div>
    </div>
  </div>
</section>

<!-- Team -->
<section class="section">
  <div class="container text-center">
    <h2 class="mb-5" data-aos="fade-up">Meet Our Team</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-md-3 col-sm-6" data-aos="flip-left">
        <div class="team-card">
          <img src="people.png" class="w-100">
          <div class="card-body">
            <h5>Prof. Tapan Kumar Sinha</h5>
            <p class="text-muted">Founder & Chief Advisor</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6" data-aos="flip-left" data-aos-delay="200">
        <div class="team-card">
          <img src="people.png" class="w-100">
          <div class="card-body">
            <h5>Amalendu Panja</h5>
            <p class="text-muted">President</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6" data-aos="flip-left" data-aos-delay="400">
        <div class="team-card">
          <img src="people.png" class="w-100">
          <div class="card-body">
            <h5>Jayanta Kumar Bhowmick</h5>
            <p class="text-muted">Editor</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6" data-aos="flip-left" data-aos-delay="600">
        <div class="team-card">
          <img src="people.png" class="w-100">
          <div class="card-body">
            <h5>Sneha Mukherjee</h5>
            <p class="text-muted">Treasurer</p>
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
        <p>Moner Sontosti is a non-profit organization working towards empowering underprivileged communities through education, healthcare and sustainable development.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="about.php">About Us</a></li>
          <li><a href="projects.php">Projects</a></li>
          <li><a href="donate.php">Donate</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Follow Us</h5>
        <a href="#"><i class="bi bi-facebook fs-4 me-3"></i></a>
        <a href="#"><i class="bi bi-twitter fs-4 me-3"></i></a>
        <a href="#"><i class="bi bi-instagram fs-4 me-3"></i></a>
        <a href="#"><i class="bi bi-linkedin fs-4"></i></a>
      </div>
    </div>
    <hr class="border-secondary">
    <p class="text-center">&copy; <?php echo date("Y"); ?> Moner Sontosti NGO. All Rights Reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true
  });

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
