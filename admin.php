<?php
$conn = new mysqli("localhost", "root", "", "clinicmanagement");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM appointments ORDER BY `appointment date` DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Pioneer Clinic</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="sidebar">
        <div class="logo-area">
            <h2>Pioneer Clinic</h2>
            <p>Admin Dashboard</p>
        </div>
        <nav>
            <a href="#" class="active">Appointments</a>
            <a href="index.html">View Website</a>
        </nav>
    </div>

    <main class="content">
        <header>
            <h1>Patient Appointments</h1>
            <div class="stats">
                Total Bookings: <?php echo $result->num_rows; ?>
            </div>
        </header>

        <section class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>" . htmlspecialchars($row["name"]) . "</td>
                                    <td>" . htmlspecialchars($row["phone"]) . "</td>
                                    <td>" . htmlspecialchars($row["email"]) . "</td>
                                    <td>" . htmlspecialchars($row["appointment date"]) . "</td>
                                    <td>" . htmlspecialchars($row["time"]) . "</td>
                                    <td><span class='badge'>" . htmlspecialchars($row["appointment type"]) . "</span></td>
                                    <td>
                                        <a href='delete.php?name=" . urlencode($row["name"]) . "' class='delete-btn' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>No appointments found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
<?php $conn->close(); ?>