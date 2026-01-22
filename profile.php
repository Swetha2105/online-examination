<?php
session_start();
include "../db.php";

// Redirect if not logged in or user type is not 'student'
if (!isset($_SESSION['user']) || $_SESSION['user_type'] != 'student') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['id'];
$user = $conn->query("SELECT username, email, created_at FROM users WHERE id='$user_id'")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <style>
        body{font-family:Arial; background:#f4f4f4; margin:0; padding:0;}
        .header{background:#607D8B; color:white; padding:15px; text-align:center;}
        .container{padding:20px;}
        .profile-card{background:white; padding:20px; border-radius:5px; box-shadow:0 2px 5px rgba(0,0,0,0.2); max-width:400px; margin:auto;}
        .profile-card h2{margin-top:0;}
        a{color:#607D8B; text-decoration:none; font-weight:bold;}
    </style>
</head>
<body>
    <div class="header">
        <h1>Student Profile</h1>
        <a href="student_dashboard.php" style="color:white;">Back to Dashboard</a>
    </div>
    <div class="container">
        <div class="profile-card">
            <h2><?php echo $user['username']; ?></h2>
            <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
            <p><strong>Member Since:</strong> <?php echo date('d M Y', strtotime($user['created_at'])); ?></p>
        </div>
    </div>
    <script>
        console.log("Profile Page Loaded");
    </script>
</body>
</html>
