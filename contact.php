<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style1.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact us</title>
    <script>
        function clearForm() {
            document.getElementById('contact-form').reset(); // Reset the form
        }
    </script>
</head>
<body>
   <div class="contact-cointainer">
    <form action="" method="POST" class="contact-left" id="contact-form" >
        <div class="contact-left-title">
            <h2>Contact Us</h2>
            <hr>
        </div>
        
        <input type="text" name="name" id="name" placeholder="Your Name" class="contact-inputs" required>
        <input type="email" name="email"  placeholder="Your Email" class="contact-inputs" required>
        <input type="text" name="message" id="message" placeholder="Your Message" class="contact-inputs" required>
        <button type="submit" name="send">Submit</button>
    </form>
    <div class="contact-right">
        <img src="assets/con2.jpg" alt="">
    </div>
   </div>
</body>
</html>

<?php 

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
if(isset($_POST['send']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];

// Include PHPMailer files
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'isamoses2004@gmail.com';                     //SMTP username
    $mail->Password   = 'kssloczcyecgvvbc';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('isamoses2004@gmail.com', $name);
    $mail->addAddress('isamoses2004@gmail.com', "Pawfect- Pet Grooming Centre");     //Add a recipient
 

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Contact Form';
    $mail->Body    = "<html>
        <head>
            <style>
                body {
                    font-family: 'Arial', sans-serif;
                    font-size: 14px;
                    color: #333;
                    line-height: 1.6;
                    margin: 0;
                    padding: 0;
                }
                .email-container {
                    width: 600px;
                    margin: 0 auto;
                    padding: 20px;
                    background-color: #f4f4f4;
                    border-radius: 8px;
                    border: 1px solid #ddd;
                }
                .email-header {
                    text-align: center;
                    padding: 10px;
                    background-color: #3f3b57;
                    color: white;
                    border-radius: 6px;
                    font-size: 18px;
                }
                .email-body {
                    margin-top: 20px;
                    padding: 15px;
                    background-color: white;
                    border-radius: 6px;
                    border: 1px solid #ddd;
                }
                .email-body p {
                    margin: 8px 0;
                }
                .email-footer {
                    text-align: center;
                    font-size: 12px;
                    margin-top: 20px;
                    color: #888;
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='email-header'>
                    <h3>New Contact Form Submission</h3>
                </div>
                <div class='email-body'>
                    <p><strong>Sender Name:</strong> $name</p>
                    <p><strong>Sender Email:</strong> $email</p>
                    <p><strong>Sender Message:</strong><br>$msg</p>
                </div>
                <div class='email-footer'>
                    <p>This is an automated email. Please do not reply.</p>
                </div>
            </div>
        </body>
    </html>";
    
    $mail->send();
    echo "<div class='success'>Message has been Sent!</div>";
} catch (Exception $e) {
    echo "<div class='alert'>Message has been Sent!</div>";
}
}

?>

