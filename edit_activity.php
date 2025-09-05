<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM activities WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Activity not found.");
}

$activity = $result->fetch_assoc();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $activity_date = $_POST['activity_date'];
    
    // Handle image upload if exists
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        $target = 'uploads/activities/' . $image_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            // Delete old image
            $old_image = 'uploads/activities/' . $activity['image'];
            if (file_exists($old_image)) unlink($old_image);
        }
    } else {
        $image_name = $activity['image']; // keep old image
    }

    $sql_update = "UPDATE activities SET title=?, activity_date=?, image=? WHERE id=?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("sssi", $title, $activity_date, $image_name, $id);
    
    if ($stmt_update->execute()) {
        $message = "Activity updated successfully!";
        $activity['title'] = $title;
        $activity['activity_date'] = $activity_date;
        $activity['image'] = $image_name;
    } else {
        $message = "Failed to update activity.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Activity</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2>Edit Activity</h2>

  <?php if($message): ?>
    <div class="alert alert-info"><?= $message ?></div>
  <?php endif; ?>

  <form action="" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Title</label>
      <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($activity['title']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Date</label>
      <input type="date" name="activity_date" class="form-control" value="<?= $activity['activity_date'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Image</label>
      <input type="file" name="image" class="form-control">
      <small>Current Image:</small><br>
      <img src="uploads/activities/<?= htmlspecialchars($activity['image']) ?>" width="120">
    </div>
    <button type="submit" class="btn btn-success">Update Activity</button>
  </form>
</div>
</body>
</html>
