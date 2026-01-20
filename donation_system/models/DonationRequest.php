<?php
require_once __DIR__ . '/../config/Database.php';

class DonationRequest {
    private $conn;
    private $table = 'donation_requests';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function createRequest($student_id, $amount, $description) {
        $stmt = $this->conn->prepare("INSERT INTO donation_requests (student_id, amount, remaining_amount, description, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("idds", $student_id, $amount, $amount, $description);
        return $stmt->execute();
    }

    public function getRequestsByStudent($student_id) {
        $stmt = $this->conn->prepare("SELECT * FROM donation_requests WHERE student_id = ?");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getAllRequests() {
        $stmt = $this->conn->prepare("SELECT dr.*, u.name as student_name FROM donation_requests dr JOIN users u ON dr.student_id = u.id WHERE dr.status != 'completed'");
        $stmt->execute();
        return $stmt->get_result();
    }

    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE donation_requests SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    public function updateRemainingAmount($id, $donation_amount) {
        // First get current remaining amount
        $stmt = $this->conn->prepare("SELECT remaining_amount FROM donation_requests WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $request = $result->fetch_assoc();

        if ($request) {
            $new_remaining = max(0, $request['remaining_amount'] - $donation_amount);

            // Update remaining amount
            $stmt = $this->conn->prepare("UPDATE donation_requests SET remaining_amount = ? WHERE id = ?");
            $stmt->bind_param("di", $new_remaining, $id);
            $update_result = $stmt->execute();

            if ($update_result) {
                // If remaining amount is 0 or very close to 0 (due to floating point precision), mark as completed
                if ($new_remaining <= 0.01) {
                    if (!$this->updateStatus($id, 'completed')) {
                        // Log error or handle failure
                        error_log("Failed to update status to completed for request $id");
                    }
                }
                return true;
            } else {
                return false;
            }
        }
        return false;
        return false;
    }

    public function getRequestById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM donation_requests WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function deleteRequest($id, $student_id) {
        // Only allow students to delete their own pending requests
        $stmt = $this->conn->prepare("DELETE FROM donation_requests WHERE id = ? AND student_id = ? AND status = 'pending'");
        $stmt->bind_param("ii", $id, $student_id);
        return $stmt->execute();
    }
}
?>