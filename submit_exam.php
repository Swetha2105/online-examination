<?php
session_start();
include "../db.php";

// Redirect if not logged in or user type is not 'student'
if (!isset($_SESSION['user']) || $_SESSION['user_type'] != 'student') {
    header("Location: ../login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $student_id = $_SESSION['id'];
    $exam_id = intval($_POST['exam_id']);
    $answers = $_POST['answer']; // array: question_id => selected option

    foreach($answers as $question_id => $ans){
        $question_id = intval($question_id);
        $ans = $conn->real_escape_string($ans);

        // Insert student answer
        $conn->query("INSERT INTO student_answers (id, exams.id, question_id, answer)
                      VALUES ('$student_id', '$exam_id', '$question_id', '$ans')");
    }

    header("Location: view_results.php?exam_id=$exam_id");
    exit;
} else {
    echo "Invalid request.";
}
?>
