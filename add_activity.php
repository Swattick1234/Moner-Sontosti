<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$message = "";
if (isset($_GET["success"])) {
    $message = "✅ Activity uploaded successfully!";
}
if (isset($_GET["error"])) {
    $message = "⚠️ Something went wrong. Please try again.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Add Activity</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .card { border-radius: 15px; padding: 30px; }
    .btn-primary { border-radius: 10px; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="card shadow-lg mx-auto" style="max-width:600px;">
      <h2 class="mb-4"><i class="bi bi-plus-circle me-2 text-primary"></i> Add New Activity</h2>

      <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
      <?php endif; ?>

      <form action="upload_activity.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Activity Title</label>
          <input type="text" name="title" class="form-control" placeholder="Enter activity title" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Activity Date</label>
          <input type="date" name="activity_date" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Activity Image</label>
          <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i> Upload Activity</button>
      </form>
    </div>
  </div>
</body>
</html>
