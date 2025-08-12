<?php
session_start();
require_once('./connection.php');

if($_SERVER['REQUEST_METHOD']=="POST"){
    $fname = $_POST['fname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $conpassword = $_POST['conpassword'];
    $role = $_POST['role'];

//md5
// $password_hash = md5($password);
// $conpassword_hash = md5($conpassword);

//bycrypt
$hash_password = password_hash($password, PASSWORD_BCRYPT);

$duplicate_query = "SELECT * FROM users WHERE email ='$email'";
$duplicate_result = mysqli_query($conn, $duplicate_query);

    if(empty($fname) || empty($email) || empty($phone) || empty($password) || empty($conpassword) || empty($role)){
        $_SESSION['error'] = "All fields are required";
        header("Location:../register.php");
        exit();
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $_SESSION['error']="Invalid email format";
        header("Location:../register.php");
    }elseif($password !== $conpassword){
        $_SESSION['error']="Password mismatch";
        header("Location:../register.php");
    }elseif(strlen($password)<8){
          $_SESSION['error']="Password must be at least 8 characters";
        header("Location:../register.php");
    }elseif(mysqli_num_rows($duplicate_result) > 0){
        $_SESSION['error']="User with email already exists";
        header("Location:../register.php");
        die();
    }else{
        $query = "INSERT INTO users(fname, email, phone, password, role) VALUES ('$fname', '$email', '$phone', '$hash_password', '$role')";

        $result = mysqli_query($conn, $query);
        if ($result){
            $_SESSION['success']= "Registration successful";
            header("Location:../login.php");
        }else {
            $_SESSION['error']= "Registration failed";
            mysqli_error($conn);
            header("Location:../register.php");
        }
    }
}
?>