<?php

session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';
session_unset();

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>":'';
}

function isActiveForm($formName, $activeForm){
    return $formName == $activeForm ? 'active': '';
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css" />
    <title>Login</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="cointainer">
        <div class="form-box login" id = "login-form">
            <form action="photos.php" method = "post">
                <h1>Login</h1>
                <?=showError($errors['login']);?>
                <div class="input-box">
                    <input type="email" name = "email" placeholder="Email" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
               
                <button type="submit" name = "login" class="btn">Login</button>
              <!--  <p>or login with social platforms</p>
                <div class="social-icons">
                    <a href="https://myaccount.google.com/personal-info"><i class='bx bxl-google'></i></a>
                    <a href="https://www.facebook.com/login/"><i class='bx bxl-facebook-circle'></i></a>
                    <a href="https://www.instagram.com/accounts/login/?hl=en"><i class='bx bxl-instagram-alt'></i></a>
                    <a href="https://in.linkedin.com/"><i class='bx bxl-linkedin-square'></i></a>
                </div>-->
            </form>
        </div>

        <div class="form-box register" id="register-form">
            <form action="photos.php" method = "post">
                <h1>Registeration</h1>
                <?=showError($errors['register']);?>
                <div class="input-box">
                    <input type="text" name = "name" placeholder="Username" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="email" name = "email" placeholder="Email" required>
                    <i class='bx bxs-envelope' ></i>
                </div>
                <div class="input-box">
                    <input type="password" name = "password" placeholder="Password" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                
                <button type="submit" name = "register" class="btn">Register</button>
             <!--   <p>or register with social platforms</p>
                <div class="social-icons">
                    <a href="https://myaccount.google.com/personal-info"><i class='bx bxl-google'></i></a>
                    <a href="https://www.facebook.com/login/"><i class='bx bxl-facebook-circle'></i></a>
                    <a href="https://www.instagram.com/accounts/login/?hl=en"><i class='bx bxl-instagram-alt'></i></a>
                    <a href="https://in.linkedin.com/"><i class='bx bxl-linkedin-square'></i></a>
                </div> -->
            </form>
        </div>
    

    <div class="toggle-box">
        <div class="toggle-panel toggle-left">
            <h1>Hello, Welcome!</h1>
            <p>Don't have an account?</p>
            <button class="btn register-btn">Register</button>
        </div>
        <div class="toggle-panel toggle-right">
            <h1>Welcome Back!</h1>
            <p>Already have an account?</p>
            <button  class="btn login-btn">Login</button>
        </div>
    </div>
    </div>
    <script src="login.js"></script>
</body>
</html>