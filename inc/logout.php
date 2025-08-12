<?php
    session_start();

    
    if(isset($_SESSION['userId'])){
        session_unset();
        session_destroy();
        
        $_SESSION['success'] = "Logout successful";
        header('location:../login.php');
        exit;
    }

  
 ?>