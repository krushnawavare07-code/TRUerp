<?php
session_start();
include "config.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $_SESSION['user'] = $email;

            header("Location: dashboard.php");
            exit();

        }else{
            echo "Wrong Password!";
        }

    }else{
        echo "User Not Found!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="login-container">

    <img src="images/logo.png" class="logo">

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button name="login">SIGN IN</button>

    </form>

</div>

