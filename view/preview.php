<?php
session_start();
// 1. Include Database Config
require_once '../config/db.php';

// 2. Connect to DB
$db = new Database();
$conn = $db->connect();

// 3. Security Check
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'student' && $_SESSION['role'] !== 'teacher')) {
    header("Location: login.php");
    exit;
}

$questions = $_SESSION['questions'] ?? [];

// --- LOGIC TO SAVE QUESTIONS TO DATABASE ---
if (isset($_POST['save_quiz'])) {
    if (!empty($questions)) {
        foreach ($questions as $q) {
            // Prepare data safely
            $text = mysqli_real_escape_string($conn, $q['question']);
            
            // Map options array (0,1,2,3) to A,B,C,D
            $optA = mysqli_real_escape_string($conn, $q['options'][0]);
            $optB = mysqli_real_escape_string($conn, $q['options'][1]);
            $optC = mysqli_real_escape_string($conn, $q['options'][2]);
            $optD = mysqli_real_escape_string($conn, $q['options'][3]);
            $correct = mysqli_real_escape_string($conn, $q['correct']); // Assumes 'A', 'B', 'C', or 'D'

            // Insert into Database
            $sql = "INSERT INTO questions (question_text, option_a, option_b, option_c, option_d, correct_option) 
                    VALUES ('$text', '$optA', '$optB', '$optC', '$optD', '$correct')";
            
            mysqli_query($conn, $sql);
        }

        // --- NEW: Add to Activity Log HERE (Once) ---
        // This prevents duplicates on the dashboard
        if (!isset($_SESSION['recent_activities'])) {
            $_SESSION['recent_activities'] = [];
        }
        
        $_SESSION['recent_activities'][] = [
            'message' => 'Quiz saved successfully!',
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // Limit log to 10 items
        if (count($_SESSION['recent_activities']) > 10) {
            array_shift($_SESSION['recent_activities']);
        }
        // ---------------------------------------------
    }

    // Now clear the session and redirect
    $_SESSION['questions'] = [];
    header("Location: homepage_teacher.php?saved=1");
    exit;
}
// --------------------------------------------

if (isset($_POST['reset_questions'])) {
    $_SESSION['questions'] = [];
    header("Location: preview.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Preview Quiz</title>
  <link rel="stylesheet" type="text/css" href="../css/homepage.css">
  <link rel="stylesheet" type="text/css" href="../css/preview.css">
</head>
<body>
  <nav class="navbar">
      <div class="logo"><a href="homepage_teacher.php">QUIZ APP</a></div>
      <div class="nav-buttons">
          <button><a href="logout.php">LOG OUT</a></button>
      </div>
  </nav>

  <div class="main-content">
    <div class="quiz-container">
      <h2>Quiz Preview</h2>
      
      <?php if (empty($questions)): ?>
        <p style="color:#888;">No questions created yet.</p>
      <?php else: ?>
        <?php foreach ($questions as $index => $q): ?>
          <div class="question-block" style="background:white; padding:15px; margin-bottom:10px; border-radius:5px;">
            <p><strong>Q<?php echo $index + 1; ?>:</strong> <?php echo htmlspecialchars($q['question']); ?></p>
            <ul>
                <li>A: <?php echo htmlspecialchars($q['options'][0]); ?></li>
                <li>B: <?php echo htmlspecialchars($q['options'][1]); ?></li>
                <li>C: <?php echo htmlspecialchars($q['options'][2]); ?></li>
                <li>D: <?php echo htmlspecialchars($q['options'][3]); ?></li>
            </ul>
            <p><em>Correct: <?php echo $q['correct']; ?></em></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <form method="post" style="margin-top:30px;">
        <a href="teacher.php"><button type="button" class="back-btn">Add More Questions</button></a>
        
        <button type="submit" name="save_quiz" class="back-btn" style="background:#27ae60; color:white; cursor:pointer;">Save Quiz to Database</button>
        
        <button type="submit" name="reset_questions" class="back-btn" style="background:#e74c3c; color:white;">Clear All</button>
      </form>
    </div>
  </div>
</body>
</html>