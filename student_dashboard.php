<?php
// student_dashboard.php
session_start();
require_once '../db.php';

// Redirect if not logged in or user type is not 'student'
if (!isset($_SESSION['user']) || $_SESSION['user_type'] != 'student') {
    header("Location: ../login.php");
    exit;
}

// Get student name
$student_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>

<style>
    /* GLOBAL RESET */
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body{
        background: #eef1f7;
        padding: 0;
        margin: 0;
    }

    /* HEADER */
    .header{
        width: 100%;
        background: linear-gradient(135deg, #4CAF50, #2e8b57);
        padding: 25px 0;
        text-align: center;
        color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .header h1{
        font-size: 2rem;
        font-weight: 600;
    }

    .header p{
        font-size: 1rem;
        opacity: 0.95;
        margin-top: 5px;
    }

    .logout-btn{
        margin-top: 12px;
        display: inline-block;
        padding: 8px 18px;
        background: white;
        color: #2e8b57;
        border-radius: 25px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .logout-btn:hover{
        background: #f2f2f2;
    }

    /* CONTAINER */
    .container{
        max-width: 1100px;
        margin: 40px auto;
        padding: 20px;
    }

    /* DASHBOARD TITLE */
    .dashboard-title{
        text-align: center;
        font-size: 1.8rem;
        margin-bottom: 30px;
        font-weight: 600;
        color: #333;
    }

    /* GRID CARDS */
    .grid{
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    /* CARD */
    .card{
        background: rgba(255,255,255,0.9);
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        backdrop-filter: blur(8px);
        transition: 0.3s ease;
        border: 1px solid rgba(200,200,200,0.3);
    }

    .card:hover{
        transform: translateY(-6px);
        box-shadow: 0 6px 25px rgba(0,0,0,0.2);
    }

    .card h2{
        margin-bottom: 10px;
        font-size: 1.3rem;
        color: #2e8b57;
        font-weight: 600;
    }

    .card a{
        text-decoration: none;
        color: #2e8b57;
        font-weight: 600;
        font-size: 1.1rem;
        letter-spacing: 0.3px;
    }

    /* OPTIONAL ICONS (MODERN LOOK) */
    .icon{
        font-size: 45px;
        margin-bottom: 12px;
        color: #2e8b57;
        opacity: 0.9;
    }

</style>
</head>
<body>

<div class="header">
    <h1>Welcome, <?php echo htmlspecialchars($student_name); ?>!</h1>
    <p>Student Dashboard</p>
    <a class="logout-btn" href="../logout.php">Logout</a>
</div>

<div class="container">
    <h2 class="dashboard-title">Your Activities</h2>

    <div class="grid">

        <div class="card">
            <div class="icon">📅</div>
            <h2><a href="view_scheduled_exams.php">View Scheduled Exams</a></h2>
        </div>

        <div class="card">
            <div class="icon">📊</div>
            <h2><a href="view_results.php">View Results</a></h2>
        </div>

        <div class="card">
            <div class="icon">📚</div>
            <h2><a href="materials_download.php">Download Materials</a></h2>
        </div>

        <div class="card">
            <div class="icon">👤</div>
            <h2><a href="profile.php">Profile</a></h2>
        </div>

    </div>
</div>

</body>
</html>
