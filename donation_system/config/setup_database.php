<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "donation_system";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db($dbname);

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'donor', 'admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Users table created successfully<br>";
} else {
    echo "Error creating users table: " . $conn->error . "<br>";
}

// Create donation_requests table
$sql = "CREATE TABLE IF NOT EXISTS donation_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    remaining_amount DECIMAL(10,2) NOT NULL,
    description TEXT,
    status ENUM('pending', 'approved', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Donation requests table created successfully<br>";
} else {
    echo "Error creating donation requests table: " . $conn->error . "<br>";
}

// Add status column if it doesn't exist (for existing databases)
$sql = "ALTER TABLE donation_requests ADD COLUMN IF NOT EXISTS status ENUM('pending', 'approved', 'completed') DEFAULT 'pending'";
if ($conn->query($sql) === TRUE) {
    echo "Status column added/verified<br>";
} else {
    echo "Error adding status column: " . $conn->error . "<br>";
}

// Update existing records to set status = 'pending' if status is NULL
$sql = "UPDATE donation_requests SET status = 'pending' WHERE status IS NULL";
if ($conn->query($sql) === TRUE) {
    echo "Existing records updated with pending status<br>";
} else {
    echo "Error updating existing records: " . $conn->error . "<br>";
}

// Create donations table
$sql = "CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    request_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(255),
    status ENUM('completed', 'pending') DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES users(id),
    FOREIGN KEY (request_id) REFERENCES donation_requests(id)
)";

if ($conn->query($sql) === TRUE) {
    echo "Donations table created successfully<br>";
} else {
    echo "Error creating donations table: " . $conn->error . "<br>";
}

// Insert admin user
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO users (name, email, password, role) VALUES ('Admin', 'admin@donation.com', '$admin_password', 'admin')";

if ($conn->query($sql) === TRUE) {
    echo "Admin user inserted successfully<br>";
} else {
    echo "Error inserting admin user: " . $conn->error . "<br>";
}

$conn->close();
echo "Database setup complete!";
?>