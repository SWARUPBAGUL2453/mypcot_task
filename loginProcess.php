<?php

session_start();
include("connect.php");

if(isset($_POST["login"])){

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Empty validation

    if(empty($email) || empty($password)){

        $_SESSION["error"] = "All fields are required";
        header("Location: login.php");
        exit();

    }

    // Check user

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user["password"])){

            $_SESSION["user"] = $user["name"];
            $_SESSION["email"] = $user["email"];

            header("Location: index.php");

        }else{

            $_SESSION["error"] = "Wrong Password";
            header("Location: login.php");

        }

    }else{

        $_SESSION["error"] = "Email Not Registered";
        header("Location: login.php");

    }

}
?>