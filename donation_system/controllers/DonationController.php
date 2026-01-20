<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../models/DonationRequest.php';
require_once __DIR__ . '/../models/Donation.php';

class DonationController {
    private $requestModel;
    private $donationModel;

    public function __construct() {
        $this->requestModel = new DonationRequest();
        $this->donationModel = new Donation();
    }

    public function handleRequest() {
        $action = isset($_GET['action']) ? $_GET['action'] : '';

        switch ($action) {
            case 'createRequest':
                $this->createRequest();
                break;
            case 'donate':
                $this->donate();
                break;
            case 'deleteRequest':
                $this->deleteRequest();
                break;
        }
    }

    public function createRequest() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['user_role'] == 'student') {
            $student_id = $_SESSION['user_id'];
            $amount = floatval($_POST['amount']);
            $description = trim($_POST['description']);

            // Validation: Check if amount is positive
            if ($amount <= 0) {
                header('Location: ../views/student_dashboard.php?error=invalid_amount');
                exit();
            }

            // Validation: Check if description is not empty
            if (empty($description)) {
                header('Location: ../views/student_dashboard.php?error=empty_description');
                exit();
            }

            if ($this->requestModel->createRequest($student_id, $amount, $description)) {
                header('Location: ../views/student_dashboard.php?success=1');
            } else {
                header('Location: ../views/student_dashboard.php?error=1');
            }
        }
    }

    public function getRequestsByStudent() {
        $student_id = $_SESSION['user_id'];
        return $this->requestModel->getRequestsByStudent($student_id);
    }

    public function getAllRequests() {
        return $this->requestModel->getAllRequests();
    }

    public function donate() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['user_role'] == 'donor') {
            $donor_id = $_SESSION['user_id'];
            $request_id = $_POST['request_id'];
            $amount = floatval($_POST['amount']);
            $payment_method = $_POST['payment_method'];

            // Validation: Check if amount is positive
            if ($amount <= 0) {
                header('Location: ../views/donor_dashboard.php?error=invalid_amount');
                exit();
            }

            // Validation: Check if amount doesn't exceed remaining amount
            $request = $this->requestModel->getRequestById($request_id);
            if (!$request || $request->num_rows == 0) {
                header('Location: ../views/donor_dashboard.php?error=request_not_found');
                exit();
            }

            $requestData = $request->fetch_assoc();
            if ($amount > $requestData['remaining_amount']) {
                header('Location: ../views/donor_dashboard.php?error=amount_exceeds_remaining');
                exit();
            }

            if ($this->donationModel->donate($donor_id, $request_id, $amount, $payment_method)) {
                // Update remaining amount in the request
                if ($this->requestModel->updateRemainingAmount($request_id, $amount)) {
                    header('Location: ../views/donor_dashboard.php?success=1');
                } else {
                    header('Location: ../views/donor_dashboard.php?error=update_failed');
                }
            } else {
                header('Location: ../views/donor_dashboard.php?error=1');
            }
        }
    }

    public function getDonationsByRequest($request_id) {
        return $this->donationModel->getDonationsByRequest($request_id);
    }

    public function getAllDonations() {
        return $this->donationModel->getAllDonations();
    }

    public function getTotalDonatedToStudent() {
        $student_id = $_SESSION['user_id'];
        return $this->donationModel->getTotalDonatedToStudent($student_id);
    }

    public function deleteRequest() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['user_role'] == 'student') {
            $request_id = $_POST['request_id'];
            $student_id = $_SESSION['user_id'];

            if ($this->requestModel->deleteRequest($request_id, $student_id)) {
                header('Location: ../views/student_dashboard.php?success=2'); // Different success code for deletion
            } else {
                header('Location: ../views/student_dashboard.php?error=delete_failed');
            }
        }
    }
}

$donationController = new DonationController();
$donationController->handleRequest();
?>