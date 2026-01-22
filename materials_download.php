<?php
session_start();
include "../db.php";

// Redirect if not logged in or user type is not 'student'
if (!isset($_SESSION['user']) || $_SESSION['user_type'] != 'student') {
    header("Location: ../login.php");
    exit;
}

// Fetch materials
$materials = $conn->query("SELECT  materials.filename, users.username as teacher
                           FROM materials
                           JOIN users ON materials.uploaded_by = users.id
                           ORDER BY materials.uploaded_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Download Materials</title>
    <style>
        body{font-family:Arial; background:#eef2f3; margin:0; padding:0;}
        .header{background:#009688; color:white; padding:15px; text-align:center;}
        .container{padding:20px;}
        table{width:100%; border-collapse: collapse;}
        th, td{border:1px solid #ddd; padding:8px; text-align:center;}
        th{background:#009688; color:white;}
        a.button{background:#4CAF50; color:white; padding:5px 10px; border-radius:3px; text-decoration:none;}
    </style>
</head>
<body>
    <div class="header">
        <h1>Materials</h1>
        <a href="student_dashboard.php" style="color:white;">Back to Dashboard</a>
    </div>
    <div class="container">
        <table>
            <tr>
                <th>Title</th>
                <th>Teacher</th>
                <th>Download</th>
            </tr>
            <?php while($m = $materials->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $m['title']; ?></td>
                <td><?php echo $m['teacher']; ?></td>
                <td><a class="button" href="../uploads/materials/<?php echo $m['filename']; ?>" download>Download</a></td>
            </tr>
            <?php } ?>
        </table>
    </div>
    <script>
        console.log("Materials Page Loaded");
    </script>
</body>
</html>
