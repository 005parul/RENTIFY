<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

  include ('connect.php');
  if(isset($_POST['reg_user'])){
    $username=$_POST['username'];
    $password=$_POST['pwd'];
    $email=$_POST['email'];
    $password=md5($password);

    $checkEmail="SELECT * FROM users where email_id='$email'";
    $result=$conn->query($checkEmail);
    if (empty($username) || empty($email) || empty($password)) {
        echo "<script>alert('All fields are required!'); window.location.href='signup.php';</script>";
    }
    if($result->num_rows > 0){
        echo "Email address already exists!";
    }
    else{
        $insertQuery="INSERT INTO users (username, email_id,password) VALUES('$username','$email','$password')";
        if ($conn->query($insertQuery) === TRUE) {
            echo "Data entered successfully";
            header("Location: loginpage.php");
            exit();
        } else {
            die("Error: " . $conn->error);
        }
        
  }
}

if(isset($_POST["login_user"])){
    $email=$_POST['email'];
    $password=$_POST['pwd'];
    $password=md5($password);
    $sql="SELECT * FROM users WHERE email_id='$email' and password='$password'"; 
    $result=$conn->query($sql);
    if($result->num_rows>0){
    //session_start();
    $row=$result->fetch_assoc();
    $_SESSION['email']= $row['email_id'];
    header("Location:homepage.php");
    exit();

}else{
    die("Incorrect email or password.");
}

}



?>