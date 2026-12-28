<?php
include "dbcon.php";
if(isset ($_POST['submit'])){
  $username = trim($_POST['username']);
  $password = $_POST['password'];

  if(empty ($username) || empty ($password)){
    echo "All fields are required";
  }
  password_hash($password, PASSWORD_DEFAULT);

  $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
  try{
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"ss",$username,$password);
    $result = mysqli_stmt_execute($stmt);
  }catch(mysqli_sql_exception $e){
    if($e->getcode() == 1062){
      echo "Username already exists";
     
    }else{
      error_log("Database error: ". $e->getMessage());
      echo "Something went wrong. Please try again later.";
    }
   exit();
  }
  
}


?>