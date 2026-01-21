<?php
session_start();
// CORRECT SECURITY CHECK
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join Quiz</title>
    <link rel="stylesheet" href="../css/homepage.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 40px; }
        .quiz-card { background: white; padding: 20px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn { background: #27ae60; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin-top: 10px;}
        .btn:hover { background-color: #2ecc71; }
    </style>
</head>
<body>
    <h1>Available Quizzes</h1>
    <a href="homepage_student.php">← Back to Dashboard</a>
    <hr>
    
    <div class="quiz-card">
        <h3>Class Assessment</h3>
        <p>Questions: 10 (Randomly selected from Teacher's Question Bank)</p>
        <p>Status: <strong>Active</strong></p>
        
        <a href="attempt_quiz.php" class="btn">Start Quiz</a>
    </div>

</body>
</html>