<?php
    session_start();
    require_once('./connection.php');

    if(isset($_GET['id'])){
        $user_id = $_GET['id'];

        $session_id = $_SESSION['userId'];

        if($user_id !== $session_id){
            $_SESSION['error'] = "Please you cannot perform a delete operation in another user's account";
            header('location: ../login[.php');
            exit();
        }
        

        $delete_query = "DELETE FROM users WHERE user_id = '$user_id'";
        $delete_result = mysqli_query($conn, $delete_query);

        if($delete_result){
            $_SESSION['success'] = "User have been deleted successfully";
            header('location: ../index.php');
        }else {
             $_SESSION['error'] = "Error deleting user";
            header('location: ../index.php');
        }
    }
    
?>