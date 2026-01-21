<?php
// Ensure we are linking to the correct Model file
require_once __DIR__ . '/../model/UserModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class SigninController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function handleSignup() {
        // 1. Collect Data from HTML Form
        $username = $_POST['username'] ?? '';
        $email    = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $role     = $_POST['role'] ?? 'student';
        
        // 2. Handle "Extra" fields that your Model requires
        // If your HTML form doesn't have these, we set defaults to prevent errors
        $fname    = $_POST['fname'] ?? 'Student'; 
        $lname    = $_POST['lname'] ?? 'User';
        $dob      = $_POST['dob'] ?? '2000-01-01';
        $school   = $_POST['school'] ?? 'XYZ University';

        // 3. Validation
        if (empty($username) || empty($email) || empty($password)) {
            echo "<script>alert('Username, Email, and Password are required!'); window.history.back();</script>";
            return;
        }

        // 4. Prepare Array for UserModel (Must match the keys in your Model code)
        $userData = [
            'username' => $username,
            'email'    => $email,
            'password' => $password,
            'role'     => $role,
            'fname'    => $fname,
            'lname'    => $lname,
            'dob'      => $dob,
            'school'   => $school
        ];

        // 5. Call the CORRECT function name: registerUser (not createUser)
        $isRegistered = $this->userModel->registerUser($userData);

        if ($isRegistered) {
            echo "<script>alert('Registration Successful! Please Login.'); window.location.href='../view/login.php';</script>";
        } else {
            echo "<script>alert('Registration Failed! Username or Email might already exist.'); window.history.back();</script>";
        }
    }
}

// Handle Request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $controller = new SigninController();
    $controller->handleSignup();
}
?>