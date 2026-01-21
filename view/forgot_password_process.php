<?php
require_once "../config/db.php";

$db = new Database();
$conn = $db->connect();

$email = $_POST['email'] ?? '';
$newPassword = $_POST['new_password'] ?? '';

if (empty($email) || empty($newPassword)) {
    echo "All fields are required.";
    exit;
}

/* Check if user exists */
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "User not found.";
    exit;
}

/* Hash new password */
$newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

/* Update password */
$update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$update->bind_param("ss", $newHashedPassword, $email);
$update->execute();

echo "Password reset successful.";
