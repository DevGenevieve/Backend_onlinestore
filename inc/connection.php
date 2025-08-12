<?php
$hostname ='localhost';
$username ='root';
$password ='';
$dbName = 'crud';

$conn = mysqli_connect($hostname,$username, $password, $dbName);
if(!$conn){
    die("connection failed:" . mysqli_connect_error());
}
?>