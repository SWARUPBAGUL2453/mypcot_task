<?php

session_start();
include("connect.php");

if(isset($_POST["register"])){

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $gender = trim($_POST["gender"]);

    // Validation

    if(empty($name) || empty($email) || empty($password) || empty($gender)){

        $_SESSION["error"] = "All fields are required";
        header("Location: register.php");
        exit();

    }

    // Email validation

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $_SESSION["error"] = "Invalid Email";
        header("Location: register.php");
        exit();

    }

    // Check existing email

    $checkEmail = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $checkEmail);

    if(mysqli_num_rows($result) > 0){

        $_SESSION["error"] = "Email already exists";
        header("Location: register.php");
        exit();

    }

    // Hash password

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert data

    $sql = "INSERT INTO users(name,email,password,gender)
            VALUES('$name','$email','$hashedPassword','$gender')";

    mysqli_query($conn,$sql);

    $_SESSION["success"] = "Registration Successful";

    header("Location: index.php");

}
?>