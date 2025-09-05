<?php
session_start();
include "db.php";

// Protect page: only logged in admin
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $date = $_POST["date"]; // new date field
    $images = $_FILES["images"];

    $uploadDir = "uploads/gallery/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    for ($i = 0; $i < count($images["name"]); $i++) {
        $fileName = time() . "_" . basename($images["name"][$i]);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($images["tmp_name"][$i], $targetPath)) {
            // Insert into DB with title, image, and date
            $stmt = $conn->prepare("INSERT INTO gallery (title, image, date) VALUES (?, ?, ?)");
            if (!$stmt) {
                die("SQL Error: " . $conn->error);
            }
            $stmt->bind_param("sss", $title, $fileName, $date);
            $stmt->execute();
        }
    }

    $message = "✅ Images uploaded successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Upload Gallery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="bi bi-heart-fill text-success me-2"></i> Moner Sontosti</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav ms-auto text-center w-100">
        <li class="nav-item"><a class="nav-link" href="admin.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
        <li class="nav-item"><a class="nav-link active" href="upload_gallery.php"><i class="bi bi-images me-1"></i> Upload Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_gallery.php"><i class="bi bi-card-list me-1"></i> Manage Gallery</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Content -->
<div class="container py-5">
  <div class="card shadow p-4">
    <h2 class="mb-4">Upload Gallery Images</h2>

    <?php if (!empty($message)): ?>
      <div class="alert alert-success text-center"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Title for Images</label>
        <input type="text" name="title" class="form-control" placeholder="Enter a title" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Select Images</label>
        <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
        <small class="text-muted">You can select multiple images at once.</small>
      </div>

      <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i> Upload Images</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
