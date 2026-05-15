<?php
$conn = new mysqli("localhost", "root", "", "clinicmanagement");

if (isset($_GET['name'])) {
    $name = $_GET['name'];
    
    // Deleting based on name (Note: ID is safer!)
    $stmt = $conn->prepare("DELETE FROM appointments WHERE name = ?");
    $stmt->bind_param("s", $name);
    
    if ($stmt->execute()) {
        header("Location: admin.php?msg=deleted");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
    
    $stmt->close();
}

$conn->close();
?>