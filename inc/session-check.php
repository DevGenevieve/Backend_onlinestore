<?php
    if(!isset($_SESSION['userId'])){
        $_SESSION['error'] = "please login to access dashboard";
        header('location: ./login.php');
        exit;
    }
?>
