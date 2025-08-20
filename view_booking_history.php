<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History</title>
    
    <!-- Link to include the styles.css file -->
    <link rel="stylesheet" href="view_booking.css"/>
</head>
<body>

    <!-- The content of the page will be displayed here -->

</body>
</html>
<?php
session_start();

// Include the database connection
include 'config.php';

// Check if the user is logged in by checking the session email
if (!isset($_SESSION['email'])) {
    echo "You need to log in first!";
    exit();
}

// Fetch the user's email from session
$email = $_SESSION['email'];

// Prepare the query to fetch the booking history for the user
$sql = "SELECT * FROM bookings WHERE email = ? ORDER BY created_at DESC"; // Fetch bookings sorted by creation date
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $email); // Bind the email as a parameter
$stmt->execute();
$result = $stmt->get_result();

// Check if the user has any bookings
if ($result->num_rows > 0) {
    // Display the bookings
    echo "<h1>Your Booking History</h1>";
    echo "<table border='1'>";
    echo "<tr>
            <th>ID</th>
            <th>Service</th>
            <th>Date</th>
            <th>Time</th>
            <th>Phone Number</th>
            <th>Created At</th>
          </tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['id']) . "</td>
                <td>" . htmlspecialchars($row['service']) . "</td>
                <td>" . htmlspecialchars($row['date']) . "</td>
                <td>" . htmlspecialchars($row['time']) . "</td>
                <td>" . htmlspecialchars($row['phoneno']) . "</td>
                <td>" . htmlspecialchars($row['created_at']) . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No bookings found.</p>";
}
?>
