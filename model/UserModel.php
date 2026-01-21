<?php
require_once __DIR__ . '/../config/db.php';

class UserModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();

        if (!$this->conn) {
            die("Database connection failed.");
        }
    }

    /* =========================
       REGISTER USER
    ========================== */
    public function registerUser($data)
    {
        // Check if username or email already exists
        $checkQuery = "SELECT id FROM users WHERE username = ? OR email = ?";
        $checkStmt = $this->conn->prepare($checkQuery);

        if (!$checkStmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        $checkStmt->bind_param("ss", $data['username'], $data['email']);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            return false; // user already exists
        }

        // Insert user
        $query = "INSERT INTO users 
            (role, fname, lname, username, email, password, dob, school)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt->bind_param(
            "ssssssss",
            $data['role'],
            $data['fname'],
            $data['lname'],
            $data['username'],
            $data['email'],
            $hashedPassword,
            $data['dob'],
            $data['school']
        );

        return $stmt->execute();
    }

    /* =========================
       LOGIN USER
    ========================== */
    public function loginUser($username, $password, $role)
    {
        $query = "SELECT * FROM users WHERE username = ? AND role = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);

        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        $stmt->bind_param("ss", $username, $role);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                return $user; // login success
            }
        }

        return false; // login failed
    }
}
