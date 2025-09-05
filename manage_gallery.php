<?php
session_start();
include "db.php";

// Protect page: only logged in admin
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get image filename
    $stmt = $conn->prepare("SELECT image FROM gallery WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows == 1) {
        $row = $res->fetch_assoc();
        $file = "uploads/gallery/" . $row['image'];
        if (file_exists($file)) unlink($file);
    }

    // Delete record
    $stmt = $conn->prepare("DELETE FROM gallery WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_gallery.php");
    exit;
}

// Fetch all gallery items
$result = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Gallery - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f0f2f5;
}
.sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background-color: #1e1e2f;
    padding-top: 60px;
}
.sidebar a {
    display: block;
    color: #cfd8dc;
    padding: 15px 25px;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 5px;
    transition: 0.3s;
    font-weight: 500;
}
.sidebar a.active, .sidebar a:hover {
    background-color: #0fbcf9;
    color: #fff;
}
.main-content {
    margin-left: 240px;
    padding: 30px;
}
.table img {
    border-radius: 10px;
    transition: transform 0.3s;
}
.table img:hover {
    transform: scale(1.1);
}
.table th, .table td {
    vertical-align: middle;
}
.card-shadow {
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    border-radius: 12px;
    transition: all 0.3s;
}
.card-shadow:hover {
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.btn-sm {
    font-size: 0.8rem;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <a href="admin.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="manage_gallery.php" class="active"><i class="bi bi-card-image me-2"></i> Manage Gallery</a>
    <a href="manage_activities.php"><i class="bi bi-list-task me-2"></i> Manage Activities</a>
    <a href="logout.php" class="text-danger mt-auto"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <h2 class="mb-4"><i class="bi bi-card-image me-2"></i> Manage Gallery</h2>
    <a href="upload_gallery.php" class="btn btn-success mb-4"><i class="bi bi-upload me-1"></i> Upload New Images</a>

    <div class="table-responsive">
        <table class="table table-hover bg-white rounded card-shadow">
            <thead class="table-dark rounded-top">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $i = 1; while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="uploads/gallery/<?= htmlspecialchars($row['image']) ?>" width="100" height="60" style="object-fit: cover;">
                        </div>
                    </td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= date("d M Y", strtotime($row['date'])) ?></td>
                    <td>
                        <a href="edit_gallery.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm mb-1"><i class="bi bi-pencil"></i> Edit</a>
                        <a href="manage_gallery.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Are you sure you want to delete this image?');"><i class="bi bi-trash"></i> Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No images found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
