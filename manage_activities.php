<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// Handle delete action
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    
    // Get image file and delete it
    $stmt_img = $conn->prepare("SELECT image FROM activities WHERE id = ?");
    $stmt_img->bind_param("i", $id);
    $stmt_img->execute();
    $result_img = $stmt_img->get_result();
    if ($result_img->num_rows > 0) {
        $row = $result_img->fetch_assoc();
        $file_path = "uploads/activities/" . $row['image'];
        if (file_exists($file_path)) unlink($file_path);
    }

    // Delete from database
    $stmt_del = $conn->prepare("DELETE FROM activities WHERE id = ?");
    $stmt_del->bind_param("i", $id);
    $stmt_del->execute();
    header("Location: manage_activities.php?msg=deleted");
    exit;
}

// Fetch all activities
$result = $conn->query("SELECT * FROM activities ORDER BY activity_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Activities - Admin</title>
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
    width: 80px;
    height: 60px;
    object-fit: cover;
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
    <a href="manage_gallery.php"><i class="bi bi-card-image me-2"></i> Manage Gallery</a>
    <a href="manage_activities.php" class="active"><i class="bi bi-list-task me-2"></i> Manage Activities</a>
    <a href="logout.php" class="text-danger mt-auto"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <h2 class="mb-4"><i class="bi bi-list-task me-2"></i> Manage Activities</h2>

    <?php if(isset($_GET['msg']) && $_GET['msg']=='deleted'): ?>
        <div class="alert alert-success">Activity deleted successfully!</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover bg-white rounded card-shadow">
            <thead class="table-dark rounded-top">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= date("d M Y", strtotime($row['activity_date'])) ?></td>
                    <td><img src="uploads/activities/<?= htmlspecialchars($row['image']) ?>" alt="Activity Image"></td>
                    <td>
                        <a href="edit_activity.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm mb-1"><i class="bi bi-pencil-square"></i> Edit</a>
                        <a href="manage_activities.php?delete_id=<?= $row['id'] ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Are you sure you want to delete this activity?');"><i class="bi bi-trash"></i> Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No activities found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
