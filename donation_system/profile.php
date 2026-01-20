<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'controllers/UserController.php';
$userController = new UserController();
$user = $userController->getUserById($_SESSION['user_id']);

if (!$user) {
    header('Location: login.php');
    exit();
}

// Determine redirect URL based on user role
$redirect_url = $_SESSION['user_role'] == 'student' ? 'views/student_dashboard.php' : 'views/donor_dashboard.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userController->updateProfile();
    exit(); // The updateProfile method will handle the redirect
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Management - Donation System</title>
    <link href="public/css/profile.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">Donation System</a>
            <div class="navbar-nav">
                <span class="navbar-text">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> (<?php echo ucfirst($_SESSION['user_role']); ?>)</span>
                <a class="nav-link" href="<?php echo $redirect_url; ?>">← Back to Dashboard</a>
                <a class="nav-link" href="controllers/UserController.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="profile-card">
                    <div class="profile-header">
                        <h2 class="text-center mb-4">Manage Your Profile</h2>
                        <p class="text-center text-muted">Update your personal information and change your password</p>
                    </div>

                    <?php if (isset($_GET['success']) && $_GET['success'] == 'profile_updated'): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> Your profile has been updated successfully.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong>
                            <?php
                            switch ($_GET['error']) {
                                case 'empty_fields':
                                    echo 'Name and email are required.';
                                    break;
                                case 'invalid_email':
                                    echo 'Please enter a valid email address.';
                                    break;
                                case 'email_taken':
                                    echo 'This email address is already taken by another user.';
                                    break;
                                case 'password_too_short':
                                    echo 'Password must be at least 6 characters long.';
                                    break;
                                case 'wrong_password':
                                    echo 'Current password is incorrect.';
                                    break;
                                case 'update_failed':
                                    echo 'Failed to update profile. Please try again.';
                                    break;
                                default:
                                    echo 'An error occurred. Please try again.';
                            }
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="profile.php" method="POST" class="profile-form" id="profileForm">
                        <!-- Personal Information Section -->
                        <div class="form-section">
                            <h4 class="section-title">
                                <i class="fas fa-user"></i> Personal Information
                            </h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="profileName" class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" id="profileName" name="name"
                                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                        <div class="invalid-feedback">
                                            Please provide your full name.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="profileEmail" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="profileEmail" name="email"
                                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid email address.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Account Type</label>
                                <input type="text" class="form-control" value="<?php echo ucfirst($user['role']); ?>" readonly>
                                <small class="form-text text-muted">Account type cannot be changed</small>
                            </div>
                        </div>

                        <!-- Password Change Section -->
                        <div class="form-section">
                            <h4 class="section-title">
                                <i class="fas fa-lock"></i> Change Password
                            </h4>
                            <div class="alert alert-info">
                                <small><strong>Note:</strong> Leave the password fields empty if you don't want to change your password.</small>
                            </div>
                            <div class="mb-3">
                                <label for="currentPassword" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="currentPassword" name="current_password"
                                       placeholder="Required to change password">
                                <small class="form-text text-muted">Enter your current password to authorize password change</small>
                            </div>
                            <div class="mb-3">
                                <label for="newPassword" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="newPassword" name="new_password"
                                       placeholder="Leave empty to keep current password" minlength="6">
                                <small class="form-text text-muted">Minimum 6 characters</small>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                            <a href="<?php echo $redirect_url; ?>" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
    <script>
        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('profileForm');
            const newPassword = document.getElementById('newPassword');
            const currentPassword = document.getElementById('currentPassword');

            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Check if user wants to change password
                if (newPassword.value.trim() !== '') {
                    // If changing password, current password is required
                    if (currentPassword.value.trim() === '') {
                        alert('Current password is required to change your password.');
                        currentPassword.focus();
                        e.preventDefault();
                        return false;
                    }

                    // Password minimum length
                    if (newPassword.value.length < 6) {
                        alert('New password must be at least 6 characters long.');
                        newPassword.focus();
                        e.preventDefault();
                        return false;
                    }
                }

                // Validate email format
                const email = document.getElementById('profileEmail').value;
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    alert('Please enter a valid email address.');
                    document.getElementById('profileEmail').focus();
                    e.preventDefault();
                    return false;
                }

                return isValid;
            });

            // Bootstrap form validation
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            });
        });
    </script>
</body>
</html>