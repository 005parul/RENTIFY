<?php
  $host="localhost";
  $user="root";
  $pass="";
  $db="rentify";
  $conn= new mysqli($host,$user,$pass,$db);
  if($conn->connect_error){
    echo "Failed to connect";
  }

?>