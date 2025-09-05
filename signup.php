<?php
session_start();
include "db.php"; // DB connection

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // Check passwords match
    if ($password !== $confirm_password) {
        $message = "❌ Passwords do not match!";
    } else {
        // Hash the password
        $hashed_password = md5($password);

        // Prepare SQL
        $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error); // This will tell us why it failed
        }

        $stmt->bind_param("ss", $username, $hashed_password);

        if ($stmt->execute()) {
            $message = "✅ Sign Up Successful! You can now <a href='login.php'>login</a>.";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Sign Up</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card shadow p-4" style="width:400px;">
    <h3 class="text-center mb-4">Admin Sign Up</h3>
    
    <?php if(!empty($message)) echo "<div class='alert alert-info'>$message</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100"><i class="bi bi-person-plus me-1"></i> Sign Up</button>
    </form>
</div>

</body>
</html>
