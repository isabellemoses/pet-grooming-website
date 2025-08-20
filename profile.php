<?php
session_start();  // Start the session

// Check if the user is logged in and the email is set in the session
if (!isset($_SESSION['email'])) {
    echo "You need to log in first!";
    exit();
}

$email = $_SESSION['email']; // Get the email from the session
//$password = $_POST['password']; // User-entered password

include 'config.php';  // Include DB connection

// Prepare the query to fetch user details from the database using the email
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $email); // Bind the email as a parameter
$stmt->execute();
$result = $stmt->get_result();

// Check if the user exists
if ($result->num_rows === 0) {
    echo "User not found.";  // If no user is found, display an error
    exit();
}

// Fetch the user data from the result
$user = $result->fetch_assoc();

// Generate a string of stars based on the length of the hashed password
$passwordLength = strlen($user['password']);
$maskedPassword = str_repeat('*', $passwordLength);  // Mask the password with stars
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="styles_profile.css">
</head>
<body>

<div class="profile-container">
        <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        
        <!-- Displaying the hashed password (only for demonstration purposes) -->
          <!-- Display the masked password with stars -->
           <!-- <p>Password: <?php echo $maskedPassword; ?></p> -->
         <p>Password: ************ </p>
          

          <a href="logout.php">Logout</a>
    </div>

</body>
</html>
