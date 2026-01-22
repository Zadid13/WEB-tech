<?php
session_start();
require_once '../config/db.php';

$db = new Database();
$conn = $db->connect();

// 1. SECURITY: Allow BOTH Student and Teacher
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'student' && $_SESSION['role'] !== 'teacher')) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$username = $_SESSION['username'];

// 2. LOGIC: Decide what data to show
if ($role === 'teacher') {
    // Teacher: Show ALL results from ALL students
    $sql = "SELECT * FROM quiz_results ORDER BY date_taken DESC";
    $stmt = $conn->prepare($sql);
} else {
    // Student: Show ONLY their own results
    $sql = "SELECT * FROM quiz_results WHERE username = ? ORDER BY date_taken DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Quiz History</title>
    <link rel="stylesheet" href="../css/homepage.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 40px; }
        .container { max-width: 1000px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .badge-pass { background-color: #27ae60; color: white; padding: 5px 10px; border-radius: 4px; font-size: 12px; }
        .badge-fail { background-color: #c0392b; color: white; padding: 5px 10px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo ($role === 'teacher') ? 'All Student Scores' : 'My Quiz History'; ?></h1>
        
        <a href="<?php echo ($role === 'teacher') ? 'homepage_teacher.php' : 'homepage_student.php'; ?>" style="text-decoration:none;">&larr; Back to Dashboard</a>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <?php if ($role === 'teacher'): ?>
                        <th>Student Name</th>
                    <?php endif; ?>
                    
                    <th>Topic</th>
                    <th>Score</th>
                    <th>Percentage</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date("M j, Y, g:i a", strtotime($row['date_taken'])); ?></td>
                    
                    <?php if ($role === 'teacher'): ?>
                        <td style="font-weight:bold; color:#2980b9;">
                            <?php echo htmlspecialchars($row['username']); ?>
                        </td>
                    <?php endif; ?>
                    
                    <td><?php echo htmlspecialchars($row['quiz_topic']); ?></td>
                    <td><?php echo $row['score'] . " / " . $row['total_questions']; ?></td>
                    <td><?php echo $row['percentage']; ?>%</td>
                    <td>
                        <?php if($row['percentage'] >= 50): ?>
                            <span class="badge-pass">Passed</span>
                        <?php else: ?>
                            <span class="badge-fail">Failed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <?php if($result->num_rows == 0): ?>
            <p style="text-align:center; margin-top:30px; color:#7f8c8d;">No quiz records found.</p>
        <?php endif; ?>
    </div>
</body>
</html>