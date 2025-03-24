<?php include('connect.php') ?>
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
            <a href="loginpage.php" title="back arrow icons"><img src="backbtn.png"/></a>
            <h2>Sign Up</h2>
            <form id="form" method="post" action="register.php">
            
                <!--Username Input-->
                <div class="input-box">
                    <input type="text" id="username" name="username" placeholder="Username" >
                </div>
                <div class="input-box">
                    <input type="email" id="email" name="email" placeholder="Email id" >
                </div>

                <!--Password input-->
                <div class="input-box">
                    <input type="password" id="pwd" name="pwd" placeholder="Password" >
                </div>

                
                
                <!--Login Button-->
               <button type="submit" id="loginBtn" class="login-btn" name="reg_user">Create Account</button>

                <!--Register Now-->
                <!-- <p>Don't have an account? <a href="#">Register Now</a></p> -->

                
            </form>

            
        </div>   
</body>

</html>
