<?php
include ('connect.php') // Include the script without issues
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
            <h2>Login</h2>
            <form id="form" method="post" action="register.php">
            
                <!--Username Input-->
                <div class="input-box">
                    <input type="email" id="email" name="email" placeholder="Email id" >
                </div>
               

                <!--Password input-->
                <div class="input-box">
                    <input type="password" id="pwd" name="pwd" placeholder="Password" >
                </div>

                <!--Options: Remember me and Forget Me-->
                <div class="options">
                    <label class="remember-me">
                        <input type="checkbox">Remember Me
                    </label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>
    
                <!--Login Button-->
                <button type="submit" id="loginBtn" class="login-btn" name="login_user">Get Started</button>

                <!--Register Now-->
                <p>Don't have an account? <a href="signup.php">Register Now</a></p>

                
            </form>

            
        </div>   
</body>

</html>
