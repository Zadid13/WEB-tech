<?php
session_start();

// Only allow admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location:/view/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../css/homepage.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="dashboard.php">QUIZ APP</a></div>
        <div class="nav-buttons">
            <a href="profile.php"><button>PROFILE</button></a>
            <a href="logout.php"><button>LOG OUT</button></a>
        </div>
    </nav>

    <div class="main-content">
        <div class="sidebar">
            <ul>
                <li><a href="admin/manage_users.php">Manage Users</a></li>
                <li><a href="admin/assign_roles.php">Assign Roles</a></li>
                <li><a href="admin/view_reports.php">View Reports</a></li>
            </ul>
        </div>

        <div class="container">
            <h2>Welcome, Admin!</h2>
            <p>Use the sidebar to manage users and monitor system analytics.</p>
        </div>
    </div>
</body>
</html>
