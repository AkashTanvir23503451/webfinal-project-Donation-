<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'student') {
    header('Location: login.php');
    exit();
}
require_once '../controllers/DonationController.php';
$donationController = new DonationController();
$requests = $donationController->getRequestsByStudent();
$totalDonated = $donationController->getTotalDonatedToStudent();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Donation System</title>
    <link href="../public/css/student_dashboard.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="#">Donation System</a>
            <div class="navbar-nav">
                <span class="navbar-text">Welcome, <?php echo $_SESSION['user_name']; ?> (Student)</span>
                <a class="nav-link" href="../profile.php">Profile</a>
                <a class="nav-link" href="../controllers/UserController.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <h2>Request Donation</h2>
                <?php if (isset($_GET['success'])): ?>
                    <?php if ($_GET['success'] == '2'): ?>
                        <div class="alert alert-success">Request deleted successfully.</div>
                    <?php elseif ($_GET['success'] == 'profile_updated'): ?>
                        <div class="alert alert-success">Profile updated successfully.</div>
                    <?php else: ?>
                        <div class="alert alert-success">Request submitted successfully.</div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <?php if ($_GET['error'] == 'delete_failed'): ?>
                        <div class="alert alert-danger">Failed to delete request. Only pending requests can be deleted.</div>
                    <?php elseif ($_GET['error'] == 'invalid_amount'): ?>
                        <div class="alert alert-danger">Invalid amount. Amount must be greater than zero.</div>
                    <?php elseif ($_GET['error'] == 'empty_description'): ?>
                        <div class="alert alert-danger">Description cannot be empty.</div>
                    <?php else: ?>
                        <div class="alert alert-danger">Failed to submit request.</div>
                    <?php endif; ?>
                <?php endif; ?>
                <form action="../controllers/DonationController.php?action=createRequest" method="POST">
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount Needed</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" id="amount" name="amount" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </form>

                <h3 class="mt-5">My Requests</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Requested</th>
                            <th>Remaining</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($request = $requests->fetch_assoc()): ?>
                            <tr>
                                <td>$<?php echo $request['amount']; ?></td>
                                <td>$<?php echo $request['remaining_amount']; ?></td>
                                <td><?php echo $request['description']; ?></td>
                                <td><?php echo ucfirst($request['status'] ?? 'unknown'); ?></td>
                                <td><?php echo $request['created_at']; ?></td>
                                <td>
                                    <?php if (strtolower($request['status']) == 'pending'): ?>
                                        <form action="../controllers/DonationController.php?action=deleteRequest" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this request?')">
                                            <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Total Donated</h5>
                    </div>
                    <div class="card-body">
                        <h3 class="text-success">$<?php echo number_format($totalDonated, 2); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form validation for request creation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form[action*="createRequest"]');
            const amountInput = document.getElementById('amount');
            const descriptionInput = document.getElementById('description');

            form.addEventListener('submit', function(e) {
                const amount = parseFloat(amountInput.value);
                const description = descriptionInput.value.trim();

                if (amount <= 0) {
                    e.preventDefault();
                    alert('Amount must be greater than zero.');
                    amountInput.focus();
                    return false;
                }

                if (description === '') {
                    e.preventDefault();
                    alert('Description cannot be empty.');
                    descriptionInput.focus();
                    return false;
                }
            });

            // Prevent negative values in amount input
            amountInput.addEventListener('input', function() {
                if (this.value < 0) {
                    this.value = 0;
                }
            });
        });
    </script>
</body>
</html>