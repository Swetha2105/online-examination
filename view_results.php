<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user']) || $_SESSION['user_type'] != 'student') {
    header("Location: ../login.php");
    exit;
}

// Student ID stored as `id`
$student_id = $_SESSION['id'];

$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;

if ($exam_id <= 0) {
    die("Invalid exam.");
}

/* =============================
   FETCH EXAM + TEACHER DETAILS
================================= */
$stmt = $conn->prepare("
    SELECT exams.title, users.name AS teacher_name
    FROM exams
    JOIN users ON exams.created_by = users.id
    WHERE exams.id = ?
");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$exam = $stmt->get_result()->fetch_assoc();

if (!$exam) {
    die("Exam not found.");
}

/* =============================
   FETCH STUDENT ANSWERS
================================= */
$stmt2 = $conn->prepare("
    SELECT sa.question_id, sa.answer AS student_answer,
           qb.answer AS correct_answer, qb.question
    FROM student_answers sa
    JOIN question_bank qb ON sa.question_id = qb.id
    WHERE sa.student_id = ? AND sa.exam_id = ?
");
$stmt2->bind_param("ii", $student_id, $exam_id);
$stmt2->execute();
$answers = $stmt2->get_result();

$score = 0;
$total = $answers->num_rows;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Exam Results</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .header {
            background: #512DA8;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .header a {
            color: #ffeb3b;
            text-decoration: none;
            font-weight: bold;
        }
        .container {
            padding: 20px;
            max-width: 900px;
            margin: auto;
        }
        .question {
            background: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 6px;
            border-left: 5px solid #512DA8;
        }
        .correct { color: green; font-weight: bold; }
        .wrong { color: red; font-weight: bold; }
        .score-box {
            background: #673AB7;
            color: white;
            padding: 20px;
            border-radius: 6px;
            text-align: center;
            font-size: 22px;
            margin-top: 25px;
        }
        .no-answers {
            background: #ffcccc;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Results: <?php echo htmlspecialchars($exam['title']); ?></h1>
    <p>Teacher: <?php echo htmlspecialchars($exam['teacher_name']); ?></p>
    <a href="student_dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="container">

    <?php if ($total == 0): ?>
        <div class="no-answers">
            <strong>No answers submitted for this exam.</strong>
        </div>

    <?php else: ?>

        <?php while ($row = $answers->fetch_assoc()) { 
            if ($row['student_answer'] == $row['correct_answer']) {
                $score++;
            }
        ?>
        <div class="question">
            <p><strong>Q:</strong> <?php echo htmlspecialchars($row['question']); ?></p>

            <p>Your Answer: 
                <span class="<?php echo ($row['student_answer'] == $row['correct_answer']) ? 'correct' : 'wrong'; ?>">
                    <?php echo htmlspecialchars($row['student_answer']); ?>
                </span>
            </p>

            <p>Correct Answer: <strong><?php echo htmlspecialchars($row['correct_answer']); ?></strong></p>
        </div>
        <?php } ?>

        <div class="score-box">
            Total Score: <?php echo $score . " / " . $total; ?>
        </div>

    <?php endif; ?>

</div>

<script>
    console.log("Results Page Loaded Successfully");
</script>

</body>
</html>
