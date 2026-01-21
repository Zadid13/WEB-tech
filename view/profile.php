<?php
session_start();
require_once '../config/db.php';

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. Fetch the User's Full Details from Database
$db = new Database();
$conn = $db->connect();

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Prepare statement to prevent SQL Injection
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Set variables (use empty string if data is missing)
$fname  = $user['fname'] ?? '';
$lname  = $user['lname'] ?? '';
$username = $user['username'] ?? '';
$email  = $user['email'] ?? '';
$dob    = $user['dob'] ?? '';
$school = $user['school'] ?? '';
$subject = $user['subject'] ?? ''; // Only for teachers typically
// Handle Profile Picture (Use default if empty)
$profile_pic = !empty($user['profile_pic']) ? $user['profile_pic'] : 'default-user.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="../css/homepage.css">
    <link rel="stylesheet" href="../css/profile.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <a href="#">QUIZ APP</a>
        </div>
        <div class="nav-buttons">
            <button>
                <a href="<?php echo ($role === 'teacher') ? 'homepage_teacher.php' : 'homepage_student.php'; ?>">HOME</a>
            </button>
            <button><a href="logout.php">LOG OUT</a></button>
        </div>
    </nav>

   <div class="main-content">
    <div class="sidebar">
        <ul>
            <?php if ($role === 'teacher'): ?>
                <li><a href="teacher.php">Create Question</a></li>
                <li><a href="quiz_history.php">Check Scores</a></li>
                <li><a href="preview.php">Preview Quiz</a></li>
                
            <?php else: ?>
                <li><a href="join_quiz.php">Join Quiz</a></li>
                <li><a href="quiz_history.php">My Scores</a></li>
                <li><a href="my_certificates.php">My Certificates</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="profile-container">
        <form method="post" action="save_profile.php" enctype="multipart/form-data">
            <div class="profile-header">
                <h3>Hello, <?php echo htmlspecialchars($username); ?></h3>
                <div class="profile-pic">
                    <img id="preview" src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile Picture" style="width:150px; height:150px; border-radius:50%; object-fit:cover;">
                    
                    <input type="file" id="fileInput" name="myfile" accept="image/*" style="display: none;">
                    </div>
            </div>

            <div class="profile-details">
                <div class="details-columns">
                    <div class="column left">
                        <label>First Name:</label>
                        <input type="text" name="fname" value="<?php echo htmlspecialchars($fname); ?>" disabled>

                        <label>Last Name:</label>
                        <input type="text" name="lname" value="<?php echo htmlspecialchars($lname); ?>" disabled>

                        <label>Username:</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" disabled>

                        <label>Email:</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" disabled>
                    </div>

                    <div class="column right">
                        <label>Date of Birth:</label>
                        <input type="date" name="dob" value="<?php echo htmlspecialchars($dob); ?>" disabled>

                        <?php if ($role === 'teacher'): ?>
                            <label>Subject Taught:</label>
                            <input type="text" name="subject" value="<?php echo htmlspecialchars($subject); ?>" disabled>
                        <?php endif; ?>

                        <label>School or Institution:</label>
                        <textarea name="school" disabled><?php echo htmlspecialchars($school); ?></textarea>
                    </div>
                </div>

                <div class="button-group">
                    <button type="button" id="editBtn">Edit Profile</button>
                    <button type="submit" id="saveBtn" disabled>Save Profile</button>
                </div>
            </div>
        </form>
    </div>
</div>

    <script>
        const editBtn = document.getElementById('editBtn');
        const saveBtn = document.getElementById('saveBtn');
        const inputs = document.querySelectorAll('.profile-details input, .profile-details textarea');
        const fileInput = document.getElementById('fileInput');
        const preview = document.getElementById('preview');

        // Enable editing when "Edit Profile" is clicked
        editBtn.addEventListener('click', () => {
            inputs.forEach(input => input.disabled = false);
            saveBtn.disabled = false; // Enable save button
            fileInput.style.display = 'block'; 
        });

        // Preview the uploaded profile picture
        fileInput.addEventListener('change', () => {
            const file = fileInput.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>