<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: login.php');
    exit();
}
require_once '../controllers/UserController.php';
require_once '../controllers/DonationController.php';
$userController = new UserController();
$donationController = new DonationController();
$users = $userController->getAllUsers();
$donations = $donationController->getAllDonations();
$requests = $donationController->getAllRequests();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Donation System</title>
    <link href="../public/css/admin_dashboard.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="#">Donation System - Admin</a>
            <div class="navbar-nav">
                <span class="navbar-text">Welcome, <?php echo $_SESSION['user_name']; ?> (Admin)</span>
                <a class="nav-link" href="../controllers/UserController.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Manage Users</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['name']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td><?php echo ucfirst($user['role']); ?></td>
                        <td>
                            <a href="../controllers/UserController.php?action=deleteUser&id=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2 class="mt-5">All Donations</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Donor</th>
                    <th>Student</th>
                    <th>Requested Amount</th>
                    <th>Donated Amount</th>
                    <th>Payment Method</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($donation = $donations->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $donation['donor_name']; ?></td>
                        <td><?php echo $donation['student_name']; ?></td>
                        <td>$<?php echo $donation['requested_amount']; ?></td>
                        <td>$<?php echo $donation['amount']; ?></td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $donation['payment_method'])); ?></td>
                        <td><?php echo $donation['created_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2 class="mt-5">All Donation Requests</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Requested Amount</th>
                    <th>Remaining Amount</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($request = $requests->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $request['student_name']; ?></td>
                        <td>$<?php echo $request['amount']; ?></td>
                        <td>$<?php echo $request['remaining_amount']; ?></td>
                        <td><?php echo $request['description']; ?></td>
                        <td><?php echo ucfirst($request['status']); ?></td>
                        <td><?php echo $request['created_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        // No scripts needed
    </script>
</body>
</html>