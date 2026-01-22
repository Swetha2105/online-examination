<?php
session_start();
include "../db.php";

// Correct session check
if (!isset($_SESSION['user']) || $_SESSION['user_type'] != 'student') {
    header("Location: ../login.php");
    exit;
}

// No teacher_id needed for students
$today = date('Y-m-d H:i:s');

// Fetch all upcoming exams created by any teacher
$sql = "
    SELECT exams.id, exams.title, exams.exam_date, exams.duration, users.name AS teacher
    FROM exams
    JOIN users ON exams.created_by = users.id
    WHERE exams.exam_date >= '$today'
    ORDER BY exams.exam_date ASC
";

$exams = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Scheduled Exams</title>
    <style>
        body{font-family:Arial; background:#f9f9f9; margin:0; padding:0;}
        .header{background:#2196F3; color:white; padding:15px; text-align:center;}
        .container{padding:20px;}
        table{width:100%; border-collapse: collapse;}
        th, td{border:1px solid #ddd; padding:8px; text-align:center;}
        th{background:#2196F3; color:white;}
        a.button{background:#4CAF50; color:white; padding:5px 10px; border-radius:3px; text-decoration:none;}
    </style>
</head>
<body>
    <div class="header">
        <h1>Scheduled Exams</h1>
        <a href="student_dashboard.php" style="color:white;">Back to Dashboard</a>
    </div>

    <div class="container">
        <table>
            <tr>
                <th>Title</th>
                <th>Teacher</th>
                <th>Scheduled Date</th>
                <th>Duration (min)</th>
                <th>Action</th>
            </tr>

            <?php if ($exams->num_rows > 0) { ?>
                <?php while($exam = $exams->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $exam['title']; ?></td>
                        <td><?php echo $exam['teacher']; ?></td>
                        <td><?php echo $exam['exam_date']; ?></td>
                        <td><?php echo $exam['duration']; ?></td>
                        <td><a class="button" href="start_exam.php?exam_id=<?php echo $exam['id']; ?>">Start Exam</a></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5">No upcoming exams</td>
                </tr>
            <?php } ?>

        </table>
    </div>

</body>
</html>
