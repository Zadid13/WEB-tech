<?php
session_start();
// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

// Initialize session array for questions if not set
if (!isset($_SESSION['questions'])) {
    $_SESSION['questions'] = [];
}

// Handle Form Submission
if (isset($_POST['add_question'])) {
    $question = $_POST['question'];
    $options = [
        $_POST['optionA'],
        $_POST['optionB'],
        $_POST['optionC'],
        $_POST['optionD']
    ];
    $correct = $_POST['correct'];
    $difficulty = $_POST['difficulty'];
    $topic = $_POST['topic'];
    $type = $_POST['type'];

    // Add to session
    $_SESSION['questions'][] = [
        'question' => $question,
        'options' => $options,
        'correct' => $correct,
        'difficulty' => $difficulty,
        'topic' => $topic,
        'type' => $type
    ];

    $message = "Question added to preview list!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Question</title>
    <link rel="stylesheet" type="text/css" href="../css/homepage.css">
    
    <style>
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; color: #2c3e50; }
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; 
        }
        .form-row { display: flex; gap: 20px; }
        .form-group.half { flex: 1; }
        .save-btn { background-color: #27ae60; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; font-size: 16px; }
        .preview-btn { background-color: #2980b9; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; font-size: 16px; margin-left: 10px; }
        .save-btn:hover { background-color: #219150; }
        textarea { height: 80px; resize: vertical; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <a href="homepage_teacher.php">QUIZ APP</a>
        </div>
        <div class="nav-buttons">
            <button><a href="homepage_teacher.php">HOME</a></button>
            <button><a href="logout.php">LOG OUT</a></button>
        </div>
    </nav>

    <div class="main-content">
        <div class="sidebar">
            <ul>
                <li><a href="teacher.php" style="background-color: #34495e; color: white;">Create Question</a></li>
                <li><a href="question_browser.php">Check Questions</a></li>
                <li><a href="preview.php">Preview Questions</a></li>
                <li><a href="quiz_history.php">Check Scores</a></li>
                <li><a href="download.php">Import Questions</a></li>
            </ul>
        </div>
        
        <div class="container">
            <h2>Create a New Question</h2>
            <?php if(isset($message)) echo "<p style='color:green; font-weight:bold; background:#d4edda; padding:10px; border-radius:4px;'>$message</p>"; ?>
            
            <form method="post" action="teacher.php" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <div class="form-group">
                    <label>Question:</label>
                    <textarea name="question" required></textarea>
                </div>

                <div class="form-group">
                    <label>Option A:</label>
                    <input type="text" name="optionA" required>
                </div>
                <div class="form-group">
                    <label>Option B:</label>
                    <input type="text" name="optionB" required>
                </div>
                <div class="form-group">
                    <label>Option C:</label>
                    <input type="text" name="optionC" required>
                </div>
                <div class="form-group">
                    <label>Option D:</label>
                    <input type="text" name="optionD" required>
                </div>

                <div class="form-row">
                    <div class="form-group half">
                        <label>Correct Answer:</label>
                        <select name="correct">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>
                    <div class="form-group half">
                        <label>Difficulty:</label>
                        <select name="difficulty">
                            <option value="Easy">Easy</option>
                            <option value="Medium">Medium</option>
                            <option value="Hard">Hard</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group half">
                        <label>Topic:</label>
                        <input type="text" name="topic" placeholder="e.g. PHP Basics" required>
                    </div>
                    <div class="form-group half">
                        <label>Type:</label>
                        <select name="type">
                            <option value="multiple_choice">Multiple Choice</option>
                            <option value="true_false">True/False</option>
                        </select>
                    </div>
                </div>

                <div class="button-group" style="margin-top: 20px;">
                    <button type="submit" name="add_question" class="save-btn">Add to Quiz</button>
                    <a href="preview.php"><button type="button" class="preview-btn">Preview Quiz</button></a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>