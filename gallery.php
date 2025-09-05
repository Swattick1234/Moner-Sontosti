<?php
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Gallery - Moner Sontosti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; font-family: Arial, sans-serif; }
    .gallery-card { border: none; transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .gallery-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
    .gallery-card img { height: 250px; object-fit: cover; width: 100%; }
  </style>
</head>
<body>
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
          <i class="bi bi-box-arrow-in-right me-1"></i> Sign Up
        </a>
      </div>
    </div>
  </div>
</nav>
<div class="container py-5">
  <h2 class="text-center mb-5 fw-bold"><i class="bi bi-images me-2 text-primary"></i>Our Gallery</h2>
  
  <div class="row g-4">
    <?php
    $sql = "SELECT * FROM gallery ORDER BY id DESC";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo '
        <div class="col-md-4 col-sm-6">
          <div class="card gallery-card shadow-sm rounded overflow-hidden">
            <a href="uploads/gallery/' . htmlspecialchars($row['image']) . '" data-lightbox="gallery" data-title="' . htmlspecialchars($row['title']) . '">
              <img src="uploads/gallery/' . htmlspecialchars($row['image']) . '" alt="Gallery Image">
            </a>
            <div class="card-body text-center">
              <h6 class="card-title mb-1">' . htmlspecialchars($row['title']) . '</h6>
              <small class="text-muted"><i class="bi bi-calendar-event me-1"></i> ' . date("d M Y", strtotime($row['date'])) . '</small>
            </div>
          </div>
        </div>';
      }
    } else {
      echo "<p class='text-center'>No gallery images uploaded yet.</p>";
    }
    ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
</body>
</html>
