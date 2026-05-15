<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clinicmanagement";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $requiredFields = ['name', 'phone', 'email', 'appointment_date', 'time', 'appointment_type'];
    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            echo "<script>alert('Please fill in all appointment fields.'); window.history.back();</script>";
            $conn->close();
            exit;
        }
    }

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $date = trim($_POST['appointment_date']);
    $time = trim($_POST['time']);
    $type = trim($_POST['appointment_type']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please enter a valid email address.'); window.history.back();</script>";
        $conn->close();
        exit;
    }

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO appointments (`name`, `phone`, `email`, `appointment date`, `time`, `appointment type`) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $phone, $email, $date, $time, $type);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment booked successfully!'); window.location.href='index.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
