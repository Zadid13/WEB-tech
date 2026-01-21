<?php
session_start();
require_once '../config/db.php';

// Connect using your Database Class
$db = new Database();
$conn = $db->connect();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$score = 0;
$total = 0;
$username = $_SESSION['username']; // Get logged-in user

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['answer'])) {
    $answers = $_POST['answer'];
    
    foreach ($answers as $q_id => $selected_option) {
        $total++;
        $q_id = intval($q_id);
        
        $sql = "SELECT correct_option FROM questions WHERE id = $q_id";
        $result = mysqli_query($conn, $sql);
        
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            if ($row && trim($row['correct_option']) == trim($selected_option)) {
                $score++;
            }
        }
    }

    // --- NEW: SAVE TO DATABASE ---
    if ($total > 0) {
        $percentage = round(($score / $total) * 100);
        
        // Insert into quiz_results table
        $stmt = $conn->prepare("INSERT INTO quiz_results (username, total_questions, score, percentage) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siii", $username, $total, $score, $percentage);
        $stmt->execute();
    }
    // -----------------------------
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Quiz Result</title>
    <link rel="stylesheet" href="../css/homepage.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 40px; text-align: center; }
        .result-card { background: white; padding: 50px; max-width: 500px; margin: 0 auto; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .score { font-size: 40px; color: #2c3e50; font-weight: bold; margin: 20px 0; }
        .btn { background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px;}
    </style>
</head>
<body>
    <div class="result-card">
        <h1>Quiz Completed!</h1>
        <div class="score">You Scored: <?php echo $score; ?> / <?php echo $total; ?></div>
        
        <br>
        <a href="quiz_history.php" class="btn">View History</a>
        <a href="homepage_student.php" class="btn">Dashboard</a>
    </div>
</body>
</html>