<?php
session_start();
require_once '../config/db.php';

$db = new Database();
$conn = $db->connect();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
// Fetch results for THIS student only
$sql = "SELECT * FROM quiz_results WHERE username = ? ORDER BY date_taken DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Scores</title>
    <link rel="stylesheet" href="../css/homepage.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 40px; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
    </style>
</head>
<body>
    <h1>My Quiz History</h1>
    <a href="homepage_student.php">← Back to Dashboard</a>

    <table>
        <tr>
            <th>Date</th>
            <th>Topic</th>
            <th>Score</th>
            <th>Percentage</th>
            <th>Status</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo date("F j, Y, g:i a", strtotime($row['date_taken'])); ?></td>
            <td><?php echo htmlspecialchars($row['quiz_topic']); ?></td>
            <td><?php echo $row['score'] . " / " . $row['total_questions']; ?></td>
            <td><?php echo $row['percentage']; ?>%</td>
            <td>
                <?php if($row['percentage'] >= 50): ?>
                    <span style="color:green; font-weight:bold;">Passed</span>
                <?php else: ?>
                    <span style="color:red; font-weight:bold;">Failed</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <?php if($result->num_rows == 0): ?>
        <p style="text-align:center; margin-top:20px;">No quizzes taken yet.</p>
    <?php endif; ?>
</body>
</html>