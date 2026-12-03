<?php 

$localhost = "localhost";
$user = "root";
$passworld = "";
$database = "db_stock";

$conn = mysqli_connect($localhost , $user , $passworld , $database);
mysqli_set_charset($conn , "utf8");

?>