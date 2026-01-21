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
// Only select passed quizzes (Score >= 50%)
$sql = "SELECT * FROM quiz_results WHERE username = ? AND percentage >= 50 ORDER BY date_taken DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Certificates</title>
    <link rel="stylesheet" href="../css/homepage.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 40px; }
        .cert-card { background: white; padding: 20px; margin-bottom: 15px; border-left: 5px solid gold; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn-download { background-color: #3498db; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; }
        .btn-download:hover { background-color: #2980b9; }
    </style>
</head>
<body>
    <h1>My Certificates</h1>
    <a href="homepage_student.php">← Back to Dashboard</a>
    <p>Certificates are available for quizzes where you scored 50% or higher.</p>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="cert-card">
            <div>
                <h3>Certificate: <?php echo htmlspecialchars($row['quiz_topic']); ?></h3>
                <p>Score: <?php echo $row['percentage']; ?>% | Date: <?php echo date("Y-m-d", strtotime($row['date_taken'])); ?></p>
            </div>
            <a href="generate_certificate.php?name=<?php echo urlencode($username); ?>&course=<?php echo urlencode($row['quiz_topic']); ?>&date=<?php echo urlencode(date('Y-m-d', strtotime($row['date_taken']))); ?>" class="btn-download" target="_blank">Download Certificate</a>
        </div>
    <?php endwhile; ?>

    <?php if($result->num_rows == 0): ?>
        <p>No certificates available. Complete a quiz with a passing grade to earn one!</p>
    <?php endif; ?>
</body>
</html>