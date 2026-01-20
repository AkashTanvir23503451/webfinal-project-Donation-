<?php
require_once __DIR__ . '/../config/Database.php';

class Donation {
    private $conn;
    private $table = 'donations';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function donate($donor_id, $request_id, $amount, $payment_method) {
        $stmt = $this->conn->prepare("INSERT INTO donations (donor_id, request_id, amount, payment_method, status) VALUES (?, ?, ?, ?, 'completed')");
        $stmt->bind_param("iids", $donor_id, $request_id, $amount, $payment_method);
        return $stmt->execute();
    }

    public function getDonationsByRequest($request_id) {
        $stmt = $this->conn->prepare("SELECT d.*, u.name as donor_name FROM donations d JOIN users u ON d.donor_id = u.id WHERE d.request_id = ?");
        $stmt->bind_param("i", $request_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getAllDonations() {
        $stmt = $this->conn->prepare("SELECT d.*, u.name as donor_name, dr.amount as requested_amount, us.name as student_name FROM donations d JOIN users u ON d.donor_id = u.id JOIN donation_requests dr ON d.request_id = dr.id JOIN users us ON dr.student_id = us.id");
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getTotalDonatedToStudent($student_id) {
        $stmt = $this->conn->prepare("SELECT SUM(d.amount) as total FROM donations d JOIN donation_requests dr ON d.request_id = dr.id WHERE dr.student_id = ?");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'] ? $row['total'] : 0;
    }
}
?>