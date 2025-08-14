<?php
$hostname = "localhost";
$port = 8080;
$username = "root";
$password = "";
$dbname = "info";

$con = mysqli_connect($hostname, $username, $password, $dbname);

if (!$con){
    die("Connection failed: " . mysqli_connect_error());
}
?> 