<?php
    session_start();
    require_once('./connection.php');

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $fname = $_REQUEST['fname'];
        $email = $_REQUEST['email'];
        $phone = $_REQUEST['phone'];
        $user_id = $_REQUEST['user_id'];

        if($fname == "" || $email == "" || $phone == ""){
            $_SESSION['error'] = "All fields are required";
            header("location: ../update_user.php?id=$user_id");

        }else{
            $update_query = "UPDATE users SET fname = '$fname', email ='$email', phone = '$phone' WHERE user_id = '$user_id'";

            $update_result = mysqli_query($conn, $update_query);

            if($update_result){
                $_SESSION['success'] = "User updated successfully";
                header("location: ../index.php");
            }else{
                $_SESSION['error'] = "Error updating user details";
                header("location: ../update_user.php?id=$user_id");
            }
        }
    }else{
        $_SESSION['error'] = "Invalid request";
        header("location: ../update_user.php?id=$user_id");
    }
?>