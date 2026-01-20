<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function handleRequest() {
        $action = isset($_GET['action']) ? $_GET['action'] : '';

        switch ($action) {
            case 'register':
                $this->register();
                break;
            case 'login':
                $this->login();
                break;
            case 'logout':
                $this->logout();
                break;
            case 'updateProfile':
                $this->updateProfile();
                break;
            case 'deleteUser':
                $this->deleteUser($_GET['id']);
                header('Location: ../views/admin_dashboard.php');
                break;
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $role = $_POST['role'];

            if ($this->userModel->register($name, $email, $password, $role)) {
                header('Location: ../views/login.php?success=1');
            } else {
                header('Location: ../views/register.php?error=1');
            }
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->userModel->login($email, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                if ($user['role'] == 'admin') {
                    header('Location: ../views/admin_dashboard.php');
                } elseif ($user['role'] == 'student') {
                    header('Location: ../views/student_dashboard.php');
                } elseif ($user['role'] == 'donor') {
                    header('Location: ../views/donor_dashboard.php');
                }
            } else {
                header('Location: ../views/login.php?error=1');
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ../views/login.php');
    }

    public function getAllUsers() {
        return $this->userModel->getAllUsers();
    }

    public function deleteUser($id) {
        return $this->userModel->deleteUser($id);
    }

    public function getUserById($user_id) {
        return $this->userModel->getUserById($user_id);
    }

    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];

            // Validate inputs
            if (empty($name) || empty($email)) {
                $redirect_url = $_SESSION['user_role'] == 'student' ? 'views/student_dashboard.php' : 'views/donor_dashboard.php';
                header('Location: ' . $redirect_url . '?error=empty_fields');
                exit();
            }

            // Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $redirect_url = $_SESSION['user_role'] == 'student' ? 'views/student_dashboard.php' : 'views/donor_dashboard.php';
                header('Location: ' . $redirect_url . '?error=invalid_email');
                exit();
            }

            // Validate password length if changing
            if (!empty($new_password) && strlen($new_password) < 6) {
                $redirect_url = $_SESSION['user_role'] == 'student' ? 'views/student_dashboard.php' : 'views/donor_dashboard.php';
                header('Location: ' . $redirect_url . '?error=password_too_short');
                exit();
            }

            // Check if email is already taken by another user
            if (!$this->userModel->isEmailAvailable($email, $user_id)) {
                $redirect_url = $_SESSION['user_role'] == 'student' ? 'views/student_dashboard.php' : 'views/donor_dashboard.php';
                header('Location: ' . $redirect_url . '?error=email_taken');
                exit();
            }

            // If changing password, verify current password
            if (!empty($new_password)) {
                if (empty($current_password) || !$this->userModel->verifyPassword($user_id, $current_password)) {
                    $redirect_url = $_SESSION['user_role'] == 'student' ? 'views/student_dashboard.php' : 'views/donor_dashboard.php';
                    header('Location: ' . $redirect_url . '?error=wrong_password');
                    exit();
                }
                $password = $new_password;
            } else {
                $password = null; // Don't change password
            }

            if ($this->userModel->updateProfile($user_id, $name, $email, $password)) {
                // Update session data
                $_SESSION['user_name'] = $name;
                $redirect_url = $_SESSION['user_role'] == 'student' ? 'views/student_dashboard.php' : 'views/donor_dashboard.php';
                header('Location: ' . $redirect_url . '?success=profile_updated');
            } else {
                $redirect_url = $_SESSION['user_role'] == 'student' ? 'views/student_dashboard.php' : 'views/donor_dashboard.php';
                header('Location: ' . $redirect_url . '?error=update_failed');
            }
        }
    }
}

$userController = new UserController();
$userController->handleRequest();
?>