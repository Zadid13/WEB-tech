<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

// 1. Include your existing Database Class
// This path is correct because we are in 'view/' and config is one folder up
require_once '../config/db.php';

// 2. Connect using the Class method (The "Object-Oriented" way)
$db = new Database();
$conn = $db->connect();

// 3. Fetch Questions
$sql = "SELECT * FROM questions ORDER BY RAND() LIMIT 10"; 
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attempt Quiz</title>
    <link rel="stylesheet" href="../css/homepage.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 40px; }
        .question-card { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .options label { display: block; padding: 10px; cursor: pointer; border: 1px solid #ddd; margin-bottom: 5px; border-radius: 4px; }
        .options label:hover { background-color: #f0f0f0; }
        .submit-btn { background-color: #27ae60; color: white; padding: 15px 30px; border: none; font-size: 16px; border-radius: 5px; cursor: pointer; }
        .submit-btn:hover { background-color: #2ecc71; }
    </style>
</head>
<body>
    <h1>Class Assessment</h1>
    <p>Answer the questions below.</p>
    
    <form action="submit_result.php" method="POST">
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            $q_num = 1;
            while($row = mysqli_fetch_assoc($result)) {
                $q_id = $row['id']; 
                ?>
                <div class="question-card">
                    <h3>Q<?php echo $q_num; ?>: <?php echo htmlspecialchars($row['question_text']); ?></h3>
                    
                    <div class="options">
                        <label><input type="radio" name="answer[<?php echo $q_id; ?>]" value="A" required> <?php echo htmlspecialchars($row['option_a']); ?></label>
                        <label><input type="radio" name="answer[<?php echo $q_id; ?>]" value="B"> <?php echo htmlspecialchars($row['option_b']); ?></label>
                        <label><input type="radio" name="answer[<?php echo $q_id; ?>]" value="C"> <?php echo htmlspecialchars($row['option_c']); ?></label>
                        <label><input type="radio" name="answer[<?php echo $q_id; ?>]" value="D"> <?php echo htmlspecialchars($row['option_d']); ?></label>
                    </div>
                </div>
                <?php
                $q_num++;
            }
        } else {
            echo "<p style='color:red;'>No questions found. Make sure you ran the SQL code in phpMyAdmin!</p>";
        }
        ?>
        <button type="submit" class="submit-btn">Submit Quiz</button>
    </form>
</body>
</html>