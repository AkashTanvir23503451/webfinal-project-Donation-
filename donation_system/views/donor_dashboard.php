<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'donor') {
    header('Location: login.php');
    exit();
}
require_once '../controllers/DonationController.php';
$donationController = new DonationController();
$requests = $donationController->getAllRequests();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - Donation System</title>
    <link href="../public/css/donor_dashboard.css" rel="stylesheet">
    <!-- Add Bootstrap CSS (if not already added) -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="#">Donation System</a>
            <div class="navbar-nav">
                <span class="navbar-text">Welcome, <?php echo $_SESSION['user_name']; ?> (Donor)</span>
                <a class="nav-link" href="../profile.php">Profile</a>
                <a class="nav-link" href="../controllers/UserController.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2>Available Donation Requests</h2>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Donation successful.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] == 'invalid_amount'): ?>
                <div class="alert alert-danger">Invalid donation amount. Amount must be greater than zero.</div>
            <?php elseif ($_GET['error'] == 'amount_exceeds_remaining'): ?>
                <div class="alert alert-danger">Donation amount cannot exceed the remaining amount needed.</div>
            <?php elseif ($_GET['error'] == 'request_not_found'): ?>
                <div class="alert alert-danger">Donation request not found.</div>
            <?php elseif ($_GET['error'] == 'empty_fields'): ?>
                <div class="alert alert-danger">Name and email are required.</div>
            <?php elseif ($_GET['error'] == 'email_taken'): ?>
                <div class="alert alert-danger">Email is already taken by another user.</div>
            <?php elseif ($_GET['error'] == 'wrong_password'): ?>
                <div class="alert alert-danger">Current password is incorrect.</div>
            <?php elseif ($_GET['error'] == 'update_failed'): ?>
                <div class="alert alert-danger">Failed to update profile.</div>
            <?php else: ?>
                <div class="alert alert-danger">Donation failed.</div>
            <?php endif; ?>
        <?php endif; ?>
        <?php if (isset($_GET['success']) && $_GET['success'] == 'profile_updated'): ?>
            <div class="alert alert-success">Profile updated successfully.</div>
        <?php endif; ?>
        <div class="row">
            <?php while ($request = $requests->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $request['student_name']; ?></h5>
                            <p class="card-text"><?php echo $request['description']; ?></p>
                            <p class="card-text"><strong>Remaining: $<?php echo $request['remaining_amount']; ?></strong></p>
                            <p class="card-text">Status: <?php echo ucfirst($request['status'] ?? 'unknown'); ?></p>
                            <?php if (strtolower($request['status']) == 'completed'): ?>
                                <button class="btn btn-secondary" disabled>Completed</button>
                            <?php else: ?>
                                <button class="btn btn-primary" onclick="openModal(<?php echo $request['id']; ?>, '<?php echo $request['student_name']; ?>', <?php echo $request['remaining_amount']; ?>)">Donate</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Donate Modal -->
    <div class="modal fade" id="donateModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Donate to <span id="studentName"></span></h5>
                    <button type="button" class="btn-close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <form action="../controllers/DonationController.php?action=donate" method="POST">
                        <input type="hidden" id="requestId" name="request_id">
                        <div class="mb-3">
                            <label for="donateAmount" class="form-label">Amount (Max: $<span id="maxAmount"></span>)</label>
                            <input type="number" step="0.01" min="0.01" class="form-control" id="donateAmount" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="paymentMethod" class="form-label">Payment Method</label>
                            <select class="form-control" id="paymentMethod" name="payment_method" required>
                                <option value="credit_card">Credit Card</option>
                                <option value="paypal">PayPal</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">Donate</button>
                    </form>
                    <!-- Close Button in Modal Body -->
                    <button type="button" class="btn btn-secondary mt-3" onclick="closeModal()">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Bootstrap and jQuery (necessary for Bootstrap modals to work) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

    <script>
        function openModal(requestId, studentName, maxAmount) {
            document.getElementById('requestId').value = requestId;
            document.getElementById('studentName').textContent = studentName;
            document.getElementById('maxAmount').textContent = maxAmount;
            document.getElementById('donateAmount').max = maxAmount;
            document.getElementById('donateAmount').value = '';

            // Open the modal using Bootstrap's modal method
            $('#donateModal').modal('show');
        }

        function closeModal() {
            // Close the modal using Bootstrap's modal method
            $('#donateModal').modal('hide');
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('#donateModal form');
            const amountInput = document.getElementById('donateAmount');

            form.addEventListener('submit', function(e) {
                const amount = parseFloat(amountInput.value);
                const maxAmount = parseFloat(amountInput.max);

                if (amount <= 0) {
                    e.preventDefault();
                    alert('Donation amount must be greater than zero.');
                    return false;
                }

                if (amount > maxAmount) {
                    e.preventDefault();
                    alert('Donation amount cannot exceed the remaining amount needed ($' + maxAmount + ').');
                    return false;
                }
            });

            // Prevent negative values
            amountInput.addEventListener('input', function() {
                if (this.value < 0) {
                    this.value = 0;
                }
            });
        });
    </script>
</body>
</html>
