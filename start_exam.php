<?php
session_start();
include "../db.php";

// Redirect if not logged in or user type is not 'student'
if (!isset($_SESSION['user']) || $_SESSION['user_type'] != 'student') {
    header("Location: ../login.php");
    exit;
}

$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;

if($exam_id <= 0){
    die("Invalid exam.");
}

// Fetch exam details
$exam = $conn->query("SELECT * FROM exams WHERE id='$exam_id'")->fetch_assoc();

// Fetch questions for this exam
$questions = $conn->query("SELECT * FROM questions WHERE exam_id='$exam_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Start Exam: <?php echo $exam['title']; ?></title>
    <style>
        body{font-family:Arial; background:#f2f2f2; margin:0; padding:0;}
        .header{background:#FF5722; color:white; padding:15px; text-align:center;}
        .container{padding:20px;}
        .question{background:white; padding:10px; margin:10px 0; border-radius:5px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        .option{margin:5px 0;}
        #submitBtn{padding:10px 20px; background:#4CAF50; color:white; border:none; border-radius:3px; cursor:pointer;}
        #timer{font-weight:bold; color:#FF0000; font-size:18px; float:right;}
        video{border:1px solid #ddd; border-radius:5px; margin:10px 0;}
    </style>
</head>
<body>
    <div class="header">
        <h1>Exam: <?php echo $exam['title']; ?></h1>
        <span id="timer"></span>
        <a href="student_dashboard.php" style="color:white; float:left;">Back to Dashboard</a>
    </div>

    <div class="container">
        <h3>Teacher Monitoring Enabled (Webcam ON)</h3>
        <video id="webcam" width="320" height="240" autoplay></video>

        <form id="examForm" method="post" action="submit_exam.php">
            <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
            <?php $qnum=1; while($q=$questions->fetch_assoc()){ ?>
                <div class="question">
                    <p><strong>Q<?php echo $qnum++; ?>:</strong> <?php echo $q['question_text']; ?></p>
                    <div class="option"><input type="radio" name="answer[<?php echo $q['id']; ?>]" value="A"> <?php echo $q['option_a']; ?></div>
                    <div class="option"><input type="radio" name="answer[<?php echo $q['id']; ?>]" value="B"> <?php echo $q['option_b']; ?></div>
                    <div class="option"><input type="radio" name="answer[<?php echo $q['id']; ?>]" value="C"> <?php echo $q['option_c']; ?></div>
                    <div class="option"><input type="radio" name="answer[<?php echo $q['id']; ?>]" value="D"> <?php echo $q['option_d']; ?></div>
                </div>
            <?php } ?>
            <button type="submit" id="submitBtn">Submit Exam</button>
        </form>
    </div>

    <script>
        // Exam Timer
        let duration = <?php echo $exam['duration']*60; ?>; // duration in seconds
        let timerDisplay = document.getElementById('timer');
        let timer = setInterval(() => {
            let minutes = Math.floor(duration/60);
            let seconds = duration % 60;
            timerDisplay.textContent = `Time Left: ${minutes}m ${seconds}s`;
            duration--;
            if(duration < 0){
                clearInterval(timer);
                alert("Time is up! Exam submitted automatically.");
                document.getElementById('examForm').submit();
            }
        }, 1000);

        // Webcam Activation
        const video = document.getElementById('webcam');
        navigator.mediaDevices.getUserMedia({ video:true, audio:false })
        .then(stream => { video.srcObject = stream; })
        .catch(err => { console.error("Webcam error: ", err); alert("Webcam access required!"); });
    </script>
</body>
</html>
