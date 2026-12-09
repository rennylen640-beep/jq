<?php
$_SERVER="localhost";
$user="root";
$password="";
$db_name="db_stock1";
$conn=mysqli_connect($_SERVER,$user,$password,$db_name);
mysqli_set_charset($conn,"utf8");
?>