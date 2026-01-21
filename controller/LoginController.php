<?php
require_once __DIR__ . '/../model/UserModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class LoginController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function handleLogin($username, $password, $role) {
        // We call loginUser from the Model. 
        // The Model handles the password_verify logic now.
        $user = $this->userModel->loginUser($username, $password, $role);

        if ($user) {
            // Login Success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // Matches 'student' or 'teacher'

            // Redirect based on role
            switch ($role) {
                case 'admin':
                    header('Location: ../view/homepage_admin.php');
                    break;
                case 'teacher':
                    header('Location: ../view/homepage_teacher.php');
                    break;
                case 'student':
                    header('Location: ../view/homepage_student.php');
                    break;
                default:
                    echo "Unknown role.";
            }
            exit;
        } else {
            // Login Failed
            echo "<script>alert('Invalid username, password, or role.'); window.location.href='../view/login.php';</script>";
        }
    }
}

// Handle Request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $controller = new LoginController();
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';

    $controller->handleLogin($username, $password, $role);
}
?>