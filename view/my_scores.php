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
    <title>My Scores</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 40px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #2c3e50; color: white; }
    </style>
</head>
<body>
    <h1>My Scores</h1>
    <a href="homepage_student.php">← Back to Dashboard</a>
    <br><br>
    
    <table>
        <tr>
            <th>Quiz Name</th>
            <th>Score</th>
            <th>Status</th>
        </tr>
        <tr>
            <td>Mid-Term Exam</td>
            <td>85%</td>
            <td style="color:green; font-weight:bold;">Passed</td>
        </tr>
        <tr>
            <td>Pop Quiz 1</td>
            <td>40%</td>
            <td style="color:red; font-weight:bold;">Failed</td>
        </tr>
    </table>
</body>
</html>