<?php
session_start();
    require_once('./connection.php');

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $email = $_REQUEST['email'];
        $password = $_REQUEST['password'];


        if($email == "" || $password == ""){
            $_SESSION['error'] = "All fields are required";
            header('location:../login.php');
        }else{
            $query = "SELECT user_id, password FROM users WHERE email ='$email'";
            $result = mysqli_query($conn, $query);

            if($result && mysqli_num_rows($result) > 0){
                $row = mysqli_fetch_assoc($result);
                $user_id = $row['user_id'];
                $stored_password = $row['password'];

                if (password_verify($password, $stored_password)){
                    $_SESSION['userId']=$user_id;

                   
                    $_SESSION['success'] = "Welcome, You have logged in successfully";
                    header('location:../index.php');
                }else{
                    $_SESSION['error'] = "Password is incorrect";
                    header('location:../login.php');
                }
            }else {
                $_SESSION['error'] = "No user found with this email";
                header('location:../login.php');
            }
        }
    }
?>