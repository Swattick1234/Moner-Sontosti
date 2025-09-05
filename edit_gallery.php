<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: manage_gallery.php");
    exit;
}

$id = intval($_GET['id']);
$message = "";

// Fetch current data
$stmt = $conn->prepare("SELECT * FROM gallery WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows != 1) {
    header("Location: manage_gallery.php");
    exit;
}
$row = $res->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $date = $_POST['date'];

    // Check if a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "uploads/gallery/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            // Delete old image
            if (file_exists($uploadDir . $row['image'])) {
                unlink($uploadDir . $row['image']);
            }
            $stmt = $conn->prepare("UPDATE gallery SET title=?, date=?, image=? WHERE id=?");
            $stmt->bind_param("sssi", $title, $date, $fileName, $id);
        } else {
            $message = "❌ Failed to upload new image!";
        }
    } else {
        // Update only title and date
        $stmt = $conn->prepare("UPDATE gallery SET title=?, date=? WHERE id=?");
        $stmt->bind_param("ssi", $title, $date, $id);
    }

    if (!empty($stmt)) {
        $stmt->execute();
        $message = "✅ Gallery image updated successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Gallery Image</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Edit Gallery Image</h2>

    <?php if($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="uploads/gallery/<?= htmlspecialchars($row['image']) ?>" width="200" style="object-fit:cover; border-radius:5px;">
        </div>

        <div class="mb-3">
            <label class="form-label">Change Image (optional)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="<?= $row['date'] ?>" required>
        </div>

        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Update</button>
        <a href="manage_gallery.php" class="btn btn-secondary ms-2"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
