<?php
 // Cookies last 1 hour
session_start();
include('connect.php')
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="lp sp styles.css">
    <!-- <script type= "text/javascript" src="script.js" defer></script> -->
</head>

<body>

    <div class="container">
        <div class="login-box">
            <a href="loginpage.php" title="back arrow icons"><img src="backbtn.png" /></a>
            <h2>Sign Up</h2>
            <form id="form" method="post" action="register.php">

                <!--Username Input-->
                <div class="input-box">
                    <input type="text" id="username" name="username" placeholder="Username">
                    <span class="error-message" id="username-error"></span>
                </div>
                <div class="input-box">
                    <input type="email" id="email" name="email" placeholder="Email id">
                    <span class="error-message" id="email-error"></span>
                </div>

                <!--Password input-->
                <div class="input-box">
                    <input type="password" id="pwd" name="pwd" placeholder="Password">
                    <span class="error-message" id="password-error"></span>
                </div>



                <!--Login Button-->
                <button type="submit" id="loginBtn" class="login-btn" name="reg_user">Create Account</button>

                <!--Register Now-->
                <!-- <p>Don't have an account? <a href="#">Register Now</a></p> -->


            </form>


        </div>
        <script>
      function validateForm() {
        let email = document.getElementById('email').value;
        let password = document.getElementById('pwd').value;
        let emailError = document.getElementById('email-error');
        let passwordError = document.getElementById('password-error');
        let username=document.getElementById('username');
        let usernameError=document.getElementById('username-error');
        let isValid = true;

        emailError.style.display = 'none';
        passwordError.style.display = 'none';
        if(username==''){
           usernameError.style.display='block';
           usernameError.innerText='Please enter a username';
           inValid=false;
        }

        if (email === '' || !email.includes('@')) {
          emailError.style.display = 'block';
          emailError.innerText = 'Please enter a valid email address';
          isValid = false;
        }

        if (password.length < 6) {
          passwordError.style.display = 'block';
          passwordError.innerText = 'Password must be at least 6 characters';
          isValid = false;
        }

        return isValid;
      }
    </script>
</body>

</html>