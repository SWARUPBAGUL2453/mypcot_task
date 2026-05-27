<?php

if(isset($_GET['id'])){
    $id = $_GET['id'];
    include("connect.php");
    $sql = "DELETE FROM dealer WHERE id = $id";
    if(mysqli_query($conn, $sql)){
        session_start();
        $_SESSION["delete"] = " Account Nill!!! Dealer Deleted Successfully";
        header("Location:index.php");
    }

}

?>