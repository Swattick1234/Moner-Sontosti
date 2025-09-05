<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// Stats counts
$activities_count = $conn->query("SELECT COUNT(*) AS total FROM activities")->fetch_assoc()['total'];
$gallery_count = $conn->query("SELECT COUNT(*) AS total FROM gallery")->fetch_assoc()['total'];

// Handle Activity Upload
$activity_msg = "";
if (isset($_POST['upload_activity'])) {
    $title = trim($_POST['activity_title']);
    $activity_date = $_POST['activity_date'];
    $image = $_FILES['activity_image'];

    $uploadDir = "uploads/activities/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $fileName = time() . "_" . basename($image["name"]);
    $targetPath = $uploadDir . $fileName;

    if (move_uploaded_file($image["tmp_name"], $targetPath)) {
        $stmt = $conn->prepare("INSERT INTO activities (title, activity_date, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $activity_date, $fileName);
        $stmt->execute();
        $activity_msg = "✅ Activity uploaded successfully!";
        $activities_count++;
    } else {
        $activity_msg = "⚠️ Failed to upload activity image.";
    }
}

// Handle Gallery Upload
$gallery_msg = "";
if (isset($_POST['upload_gallery'])) {
    $gallery_title = trim($_POST['gallery_title']);
    $gallery_date = $_POST['gallery_date'];
    $images = $_FILES['gallery_images'];

    $uploadDir = "uploads/gallery/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    for ($i = 0; $i < count($images['name']); $i++) {
        $fileName = time() . "_" . basename($images['name'][$i]);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($images['tmp_name'][$i], $targetPath)) {
            $stmt = $conn->prepare("INSERT INTO gallery (title, image, date) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $gallery_title, $fileName, $gallery_date);
            $stmt->execute();
            $gallery_count++;
        }
    }
    $gallery_msg = "✅ Gallery images uploaded successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Moner Sontosti</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: #f5f6fa; font-family: 'Segoe UI', sans-serif; }
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    background: #1e272e;
    padding-top: 60px;
    overflow-y: auto;
}
.sidebar h3 { color: #fff; margin-bottom: 20px; }
.sidebar a {
    color: #dcdde1;
    display: block;
    padding: 12px 25px;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 5px;
    transition: 0.3s;
    font-weight: 500;
}
.sidebar a.active, .sidebar a:hover {
    background: #0fbcf9;
    color: #fff;
}
.content { margin-left: 270px; padding: 30px; }
.card-hover:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); transition: all 0.3s ease; }
.card-icon { font-size: 2.5rem; color: #0fbcf9; }
.form-card { border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); transition: all 0.3s; margin-bottom: 30px; }
.form-card:hover { box-shadow: 0 12px 25px rgba(0,0,0,0.15); }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar d-flex flex-column">
    <h3 class="text-center">Admin Panel</h3>
    <a href="admin.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="manage_gallery.php"><i class="bi bi-card-list me-2"></i> Manage Gallery</a>
    <a href="manage_activities.php"><i class="bi bi-kanban me-2"></i> Manage Activities</a>
    <a href="logout.php" class="mt-auto text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="content">
    <h2 class="mb-4">Welcome, Admin 👋</h2>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card p-4 card-hover shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-kanban card-icon me-3"></i>
                    <div>
                        <h5>Activities</h5>
                        <h3><?= $activities_count ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 card-hover shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-images card-icon me-3"></i>
                    <div>
                        <h5>Gallery Items</h5>
                        <h3><?= $gallery_count ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Activity Form -->
    <div class="card shadow-lg p-5 form-card">
      <h2 class="mb-4"><i class="bi bi-plus-circle me-2 text-primary"></i> Add New Activity</h2>
      <?php if($activity_msg): ?>
        <div class="alert alert-info"><?= $activity_msg ?></div>
      <?php endif; ?>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="upload_activity" value="1">
        <div class="mb-3">
          <label class="form-label fw-semibold">Activity Title</label>
          <input type="text" name="activity_title" class="form-control" placeholder="Enter activity title" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Activity Date</label>
          <input type="date" name="activity_date" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Activity Image</label>
          <input type="file" name="activity_image" class="form-control" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i> Upload Activity</button>
      </form>
    </div>

    <!-- Upload Gallery Form -->
    <div class="card shadow-lg p-5 form-card">
      <h2 class="mb-4"><i class="bi bi-images me-2 text-success"></i> Upload Gallery Images</h2>
      <?php if($gallery_msg): ?>
        <div class="alert alert-success"><?= $gallery_msg ?></div>
      <?php endif; ?>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="upload_gallery" value="1">
        <div class="mb-3">
          <label class="form-label fw-semibold">Gallery Title</label>
          <input type="text" name="gallery_title" class="form-control" placeholder="Enter gallery title" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Date</label>
          <input type="date" name="gallery_date" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Select Images</label>
          <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple required>
          <small class="text-muted">You can select multiple images at once.</small>
        </div>
        <button type="submit" class="btn btn-success"><i class="bi bi-upload me-1"></i> Upload Gallery</button>
      </form>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
