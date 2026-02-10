<?php
session_start();
include "config.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['register'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    // CHECK IF EMAIL EXISTS
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$check);

    if(mysqli_num_rows($result) > 0){

        echo "Email already registered!";

    }else{

        // HASH PASSWORD (CRITICAL SECURITY STEP)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(email,password)
                VALUES('$email','$hashedPassword')";

        if(mysqli_query($conn,$sql)){

            echo "Registration Successful!";

            // Optional auto-login
            $_SESSION['user'] = $email;
            header("Location: dashboard.php");
            exit();

        }else{
            echo "Something went wrong!";
        }
    }
}
?>
