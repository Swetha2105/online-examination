<?php
// generate_questions.php
session_start();
require_once '../db.php';

if(!isset($_SESSION['user']) || $_SESSION['user_type'] != 'teacher'){
    header("Location: ../login.php");
    exit;
}

$teacher_name = $_SESSION['user_name'];
$message = "";

// Handle adding a new question manually
if(isset($_POST['add_question'])){
    $exam_id = $_POST['exam_id'];
    $question_text = $_POST['question_text'];
    $question_type = $_POST['question_type'];

    $stmt = $conn->prepare("INSERT INTO questions (exam_id, question_text, question_type) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $exam_id, $question_text, $question_type);
    if($stmt->execute()){
        $message = "Question added successfully!";
    } else {
        $message = "Error adding question!";
    }
}

// Fetch exams created by teacher
$stmt = $conn->prepare("SELECT * FROM exams WHERE created_by=? ORDER BY exam_date DESC");
$stmt->bind_param("i", $_SESSION['user']);
$stmt->execute();
$exams_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generate Questions</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;}
body{background:#f0f2f5;}
header{background:#4facfe;color:white;padding:20px;text-align:center;}
nav{background:#00f2fe;padding:10px;display:flex;justify-content:center;gap:10px;}
nav a{text-decoration:none;color:white;font-weight:bold;padding:8px 15px;border-radius:5px;transition:0.3s;}
nav a:hover{background:rgba(255,255,255,0.3);}
.container{padding:20px; max-width:700px;margin:20px auto;background:white;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h2{margin-bottom:20px;}
select, textarea, input, button{width:100%;padding:12px;margin:10px 0;border-radius:8px;border:1px solid #ccc;}
button{background:#4facfe;color:white;border:none;cursor:pointer;transition:0.3s;}
button:hover{background:#00f2fe;}
.message{margin:10px 0;color:green;font-weight:bold;}
</style>
</head>
<body>
<header>
    <h1>Welcome, <?php echo htmlspecialchars($teacher_name); ?></h1>
</header>
<nav>
    <a href="teacher_dashboard.php">Dashboard</a>
    <a href="create_exam.php">Create Exam</a>
    <a href="manage_exams.php">Manage Exams</a>
    <a href="upload_materials.php">Upload Materials</a>
    <a href="question_bank.php">Question Bank</a>
    <a href="generate_questions.php">Generate Questions</a>
    <a href="student_reports.php">Reports</a>
    <a href="exam_monitor.php">Monitor Exams</a>
    <a href="settings.php">Settings</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Generate / Add Questions</h2>
    <?php if($message) echo "<div class='message'>$message</div>"; ?>
    <form method="POST">
        <label for="exam_id">Select Exam:</label>
        <select name="exam_id" id="exam_id" required>
            <option value="">--Select Exam--</option>
            <?php while($exam = $exams_result->fetch_assoc()): ?>
                <option value="<?php echo $exam['id']; ?>"><?php echo htmlspecialchars($exam['title']); ?></option>
            <?php endwhile; ?>
        </select>

        <label for="question_text">Question Text:</label>
        <textarea name="question_text" id="question_text" placeholder="Enter the question" required></textarea>

        <label for="question_type">Question Type:</label>
        <select name="question_type" id="question_type" required>
            <option value="multiple_choice">Multiple Choice</option>
            <option value="short_answer">Short Answer</option>
            <option value="descriptive">Descriptive</option>
        </select>

        <button type="submit" name="add_question">Add Question</button>
    </form>
</div>

<script>
console.log("Generate Questions Page Loaded");
</script>
</body>
</html>
