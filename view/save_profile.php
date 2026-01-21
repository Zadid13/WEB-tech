<?php
session_start();
require_once '../config/db.php';

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. Connect to DB
$db = new Database();
$conn = $db->connect();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_SESSION['user_id'];
    
    // 3. Get Text Data from Form
    $fname = $_POST['fname'] ?? '';
    $lname = $_POST['lname'] ?? '';
    $dob   = $_POST['dob'] ?? '';
    $school = $_POST['school'] ?? '';
    $subject = $_POST['subject'] ?? ''; 

    // 4. Update Text Data in Database
    $sql = "UPDATE users SET fname=?, lname=?, dob=?, school=?, subject=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $fname, $lname, $dob, $school, $subject, $id);
    
    if ($stmt->execute()) {
        $message = "Profile Updated Successfully!";
    } else {
        $message = "Error updating text: " . $conn->error;
    }

    // 5. Handle Image Upload
    if (isset($_FILES['myfile']) && $_FILES['myfile']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['myfile']['tmp_name'];
        $fileName = $_FILES['myfile']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        
        $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');
        
        if (in_array($fileExtension, $allowedfileExtensions)) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = '../uploads/';
            
            // Create folder if not exists
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            
            $dest_path = $uploadFileDir . $newFileName;

            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                // Update Image Path in DB
                // Ensure 'profile_pic' column exists in your users table
                // ALTER TABLE users ADD COLUMN profile_pic VARCHAR(255);
                $sqlImg = "UPDATE users SET profile_pic=? WHERE id=?";
                $stmtImg = $conn->prepare($sqlImg);
                $stmtImg->bind_param("si", $dest_path, $id);
                $stmtImg->execute();
            }
        }
    }

    // 6. Redirect back to Profile
    echo "<script>alert('$message'); window.location.href='profile.php';</script>";
}
?>