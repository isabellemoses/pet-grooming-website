<?php
session_start();
require_once 'config.php';

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$currentDate = date('Y-m-d');

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $submittedDate = $_POST['date'];

    // If the submitted date is in the past, return an error
    if ($submittedDate < $currentDate) {
        echo "<script type='text/javascript'>alert('Error: You cannot book a session for a past date');</script>";
        exit();
    }

    // Check if the time slot is already booked
    $query = "SELECT * FROM bookings WHERE date = ? AND time = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $submittedDate, $_POST['time']); // Binding both date and time
    $stmt->execute();

    $result = $stmt->get_result();

    // Continue with the booking process only if the time slot is not already booked
    if ($result->num_rows > 0) {
        echo "<script type='text/javascript'>alert('Sorry, this time slot is already booked');</script>";
    } else {
        // Retrieve user inputs
        $name = htmlspecialchars(trim($_POST['name']));
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $phoneno = $_POST['phoneno'];
        $service = htmlspecialchars(trim($_POST['service']));
        $time = htmlspecialchars(trim($_POST['time']));

         // Ensure email validation
         if (!$email) {
            echo "<script type='text/javascript'>alert('Error: Invalid email address');</script>";
            exit();
        }
        


        // Insert booking into the database
        $insertStmt = $conn->prepare("INSERT INTO bookings (name, email, phoneno, service, date, time) VALUES (?, ?, ?, ?, ?, ?)");
        $insertStmt->bind_param("ssssss", $name, $email, $phoneno, $service, $submittedDate, $time);

        if ($insertStmt->execute()) {
            echo "<script type='text/javascript'>alert('Booking successful!');</script>";
             // Now send the confirmation email using PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();                                            // Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                        // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                    // Enable SMTP authentication
            $mail->Username   = 'isamoses2004@gmail.com';                // SMTP username
            $mail->Password   = 'kssloczcyecgvvbc';                      // SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;             // Enable implicit TLS encryption
            $mail->Port       = 465;                                     // TCP port to connect to

            // Recipients
            $mail->setFrom('isamoses2004@gmail.com', 'Pawfect - Pet Grooming Centre');
            $mail->addAddress($email, $name);                            // Add a recipient

            // Content
            $mail->isHTML(true);                                         // Set email format to HTML
            $mail->Subject = 'Appointment status';
            $mail->Body    = '
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .email-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }
        .header h1 {
            color: #3f3b57;
            font-size: 28px;
            margin: 0;
            font-weight: 600;
        }
        .content {
            font-size: 16px;
            line-height: 1.6;
            padding: 20px 0;
        }
        .content p {
            margin-bottom: 15px;
        }
        .content strong {
            font-weight: 600;
            color: #3f3b57;
        }
        .highlight {
            color: #3f3b57;
            font-weight: 600;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            font-size: 14px;
            color: #888;
            border-top: 2px solid #eee;
            margin-top: 20px;
        }
        .footer a {
            color: #3f3b57;
            text-decoration: none;
            font-weight: 600;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .important {
            color: #ff6f61;
            font-weight: bold;
        }
        .button {
            background-color: #3f3b57;
            color: white;
            padding: 12px 20px;
            text-align: center;
            border-radius: 25px;
            text-decoration: none;
            font-size: 16px;
            display: inline-block;
            margin-top: 20px;
        }
        .button:hover {
            background-color: #ff6f61;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Appointment Confirmation</h1>
        </div>
        <div class="content">
            <p>Dear <span class="highlight">' . $name . '</span>,</p>
            <p>Thank you for booking your grooming appointment with us! We are excited to confirm your appointment and provide your pet with a top-notch grooming experience.</p>
            
            <p><strong>Appointment Details:</strong></p>
            <p><strong>Appointment Date:</strong> <span class="highlight">' . $submittedDate . '</span></p>
            <p><strong>Appointment Time:</strong> <span class="highlight">' . $time . '</span></p>
            <p><strong>Service Booked:</strong> <span class="highlight">' . $service . '</span></p>

            <p class="important">Please make sure to arrive 10 minutes early for your appointment. If you need to reschedule, feel free to contact us at least 24 hours in advance.</p>
            
            <p>We look forward to seeing you and your pet on the scheduled day! If you have any questions or concerns, don’t hesitate to reach out to us.</p>
            
            <p>Best regards,</p>
            <p><strong>The Grooming Team</strong></p>
        </div>
        <div class="footer">
            <p>If you need further assistance, feel free to <a href="mailto:support@example.com">contact us</a>.</p>
            <p>Thank you for choosing our grooming service.</p>
            
        </div>
    </div>
</body>
</html>';

            // Send the email
            $mail->send();
            echo "<script type='text/javascript'>alert('Message has been sent to your email address.');</script>";

        } catch (Exception $e) {
            echo "<br>Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            error_log("Mailer Error: " . $mail->ErrorInfo);
        }
        } else {
            echo "Error: " . $insertStmt->error;
        }

        // Close the insert statement
        $insertStmt->close();
    }

    // Close the check availability statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>
