<?php
session_start();
require_once '../config/db.php';

// 1. Security Check (Teacher Only)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

// 2. Connect to Database
$db = new Database();
$conn = $db->connect();

// 3. Handle Deletion (Optional: lets you delete bad questions)
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $sql = "DELETE FROM questions WHERE id = $id";
    mysqli_query($conn, $sql);
    echo "<script>alert('Question deleted.'); window.location.href='question_browser.php';</script>";
}

// 4. Fetch Questions
$sql = "SELECT * FROM questions ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Question Bank</title>
    <link rel="stylesheet" href="../css/homepage.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 40px; }
        .q-card { background: white; padding: 20px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .q-header { display: flex; justify-content: space-between; font-weight: bold; color: #2c3e50; margin-bottom: 10px; }
        .options { margin-left: 20px; color: #555; font-size: 0.9em; }
        .correct { color: #27ae60; font-weight: bold; }
        .btn-delete { color: red; text-decoration: none; font-size: 0.9em; border: 1px solid red; padding: 2px 8px; border-radius: 4px; }
        .btn-delete:hover { background: red; color: white; }
    </style>
</head>
<body>
    <h1>Question Bank</h1>
    <a href="homepage_teacher.php">&larr; Back to Dashboard</a> | 
    <a href="teacher.php" style="color:green; font-weight:bold;">+ Add New Question</a>
    <hr>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="q-card">
                <div class="q-header">
                    <span>Q<?php echo $row['id']; ?>: <?php echo htmlspecialchars($row['question_text']); ?></span>
                    <a href="question_browser.php?delete_id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this question?');">Delete</a>
                </div>
                <div class="options">
                    A) <?php echo htmlspecialchars($row['option_a']); ?><br>
                    B) <?php echo htmlspecialchars($row['option_b']); ?><br>
                    C) <?php echo htmlspecialchars($row['option_c']); ?><br>
                    D) <?php echo htmlspecialchars($row['option_d']); ?><br>
                    <span class="correct">Correct Answer: <?php echo $row['correct_option']; ?></span>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No questions found in the database.</p>
    <?php endif; ?>
</body>
</html>