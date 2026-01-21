<?php
session_start();

// Security Check: Matches your LoginController variable
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/homepage.css">
    <style>
        /* Optional: Add this style if your sidebar looks plain */
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; min-height: 100vh; margin: 0; }
        .sidebar { width: 250px; background-color: #2c3e50; color: white; display: flex; flex-direction: column; padding: 20px; }
        .sidebar a { text-decoration: none; color: #bdc3c7; padding: 15px; display: block; }
        .sidebar a:hover { background-color: #34495e; color: white; }
        .main-content { flex: 1; padding: 40px; }
    </style>
</head>
<body>
    <nav class="navbar" style="display:none;"> <div class="logo"><a href="#">QUIZ APP</a></div>
        <div class="nav-buttons">
            <button><a href="profile.html">PROFILE</a></button>
            <button><a href="logout.php">LOG OUT</a></button>
        </div>
    </nav>

    <div class="sidebar">
        <h2>QUIZ APP</h2>
        <ul>
            <li><a href="join_quiz.php">Join Quiz</a></li>
            
            <li><a href="quiz_history.php">My Scores</a></li>
            
            <li><a href="my_certificates.php">My Certificates</a></li>
            
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php" style="background:#e74c3c;">Log Out</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="container">
            <h2>Welcome, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Student'; ?>!</h2>
            <p>Select an option from the sidebar to continue.</p>
        </div>
    </div>
</body>
</html>