<?php
session_start();
include "db.php"; // Database connection

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $activity_date = $_POST['activity_date'];

    // Check if image was uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        $uploadDir = "uploads/activities/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Create folder if not exists
        }

        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = time() . "_" . basename($_FILES['image']['name']); // Unique filename
        $destPath = $uploadDir . $fileName;

        // Move uploaded file to destination
        if (move_uploaded_file($fileTmpPath, $destPath)) {

            // Insert record into database
            $stmt = $conn->prepare("INSERT INTO activities (title, activity_date, image) VALUES (?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sss", $title, $activity_date, $fileName);
                if ($stmt->execute()) {
                    header("Location: admin.php?success=1");
                    exit;
                } else {
                    header("Location: admin.php?error=1");
                    exit;
                }
            } else {
                header("Location: admin.php?error=1");
                exit;
            }

        } else {
            header("Location: admin.php?error=1");
            exit;
        }

    } else {
        header("Location: admin.php?error=1");
        exit;
    }

} else {
    header("Location: admin.php");
    exit;
}
?>
