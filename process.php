<?php 

include("connect.php");
if(isset($_POST["create"])){
    $dealer = mysqli_real_escape_string($conn, $_POST["dealer"]);
    $product = mysqli_real_escape_string($conn, $_POST["product"]);
    $payment = mysqli_real_escape_string($conn, $_POST["payment"]);
    $description = mysqli_real_escape_string($conn, $_POST["description"]);
    $sql = "INSERT INTO dealer (dealer, product, payment, description) VALUES ('$dealer', '$product', '$payment', '$description')";

    if(mysqli_query($conn, $sql)){
        session_start();
        $_SESSION["create"] = "Dealer Added Successfully";
        header("Location:index.php");
        // exit();
    }
    else{
        die("something went wrong");
    }
}


if(isset($_POST["edit"])){
    $dealer = mysqli_real_escape_string($conn, $_POST["dealer"]);
    $product = mysqli_real_escape_string($conn, $_POST["product"]);
    $payment = mysqli_real_escape_string($conn, $_POST["payment"]);
    $description = mysqli_real_escape_string($conn, $_POST["description"]);
    $id = mysqli_real_escape_string($conn, $_POST["id"]);
    $sql = "UPDATE dealer SET dealer = '$dealer', product = '$product', payment = '$payment', description = '$description' WHERE id = '$id'";

    if(mysqli_query($conn, $sql)){
        session_start();
        $_SESSION["edit"] = "Dealer Updated Successfully";
        header("Location:index.php");
        // exit();
    }
    else{
        die("something went wrong");
    }
}


?>