<?php
session_start();
// Redirect if not logged in or user type is not 'student'
if (!isset($_SESSION['user']) || $_SESSION['user_type'] != 'student') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam Camera</title>
    <style>
        body{font-family:Arial; background:#f9f9f9; margin:0; padding:0;}
        .header{background:#E91E63; color:white; padding:15px; text-align:center;}
        .container{padding:20px; text-align:center;}
        video{border:1px solid #ddd; border-radius:5px;}
    </style>
</head>
<body>
    <div class="header">
        <h1>Exam Webcam Monitoring</h1>
    </div>
    <div class="container">
        <video id="webcam" width="480" height="360" autoplay></video>
        <p>Webcam is ON for exam monitoring.</p>
    </div>

    <script>
        const video = document.getElementById('webcam');
        navigator.mediaDevices.getUserMedia({ video:true, audio:false })
        .then(stream => { video.srcObject = stream; })
        .catch(err => { console.error("Webcam error: ", err); alert("Webcam access is required for the exam!"); });
    </script>
</body>
</html>
