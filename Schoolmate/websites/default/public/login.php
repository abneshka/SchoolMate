<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>SchoolMate - Login</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        /* Optional: floating pop-up style for messages */
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
        }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <div class="left-image">
        <img src="image/WhatsApp Image 2025-08-12 at 12.36.36_ab85230f.jpg" alt="School Building" />
    </div>

    <div class="login-box">
        <div class="logo">
            <img src="image/image.png" alt="SchoolMate Logo" />
            <h2>SchoolMate</h2>
        </div>

        <h1 class="login-title">Log In</h1>
        <p class="subtitle">Welcome back! Please enter your details</p>

        <!-- Display success message from registration -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="message success">
                <?php 
                    echo $_SESSION['success']; 
                    unset($_SESSION['success']); 
                ?>
            </div>
        <?php endif; ?>

        <!-- Display login error message -->
        <?php if(isset($_SESSION['error'])): ?>
            <div class="message error">
                <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']); 
                ?>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter Your Email" required />

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter Password" required />

            <div class="options">
                <label><input type="checkbox" name="remember" /> Remember?</label>
                <a href="#">Forgot Password?</a>
            </div>

            <button type="submit" class="btn">Log In</button>
        </form>

        <div class="or">Or</div>

        <div class="social-login">
            <a href="login-google.php">
                <img src="image/icons8-google-48.png" alt="Login with Google" />
            </a>
            <a href="login-facebook.php">
                <img src="image/icons8-facebook-48.png" alt="Login with Facebook" />
            </a>
        </div>

        <p class="signup-text">
            Don’t have an account? <a href="register.php">Sign up</a>
        </p>
    </div>
</div>

</body>
</html>
