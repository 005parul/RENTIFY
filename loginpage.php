<?php
session_start();
ob_start(); 
include ('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['pwd']; 

    $query = "SELECT * FROM users WHERE email_id='$email' LIMIT 1";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) { // Ensure passwords are hashed
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            echo "Session set successfully. Redirecting...";
            header("Location: homepage.php");
            exit();
        } else {
            echo "<script>alert('Invalid Credentials'); window.location.href='loginpage.php';</script>";
        }
    } else {
        echo "<script>alert('User Not Found'); window.location.href='loginpage.php';</script>";
    }
}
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
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $email = $_POST['email'];
                    $password = $_POST['pwd'];
                
                    $query = "SELECT * FROM users WHERE email_id='$email' AND password='$password'";
                    $result = mysqli_query($conn, $query);
                
                    if (mysqli_num_rows($result) == 1) {
                        $user = mysqli_fetch_assoc($result);
                        
                        // Storing all relevant session details
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['email'] = $user['email_id'];
                
                        header("Location: homepage.php"); // Redirect after successful login
                        exit();
                    } else {
                        echo "Invalid credentials!";
                    }
                }
                ?>
            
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
