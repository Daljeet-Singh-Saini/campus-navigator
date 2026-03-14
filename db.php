<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "campus_navigation";

$conn = mysqli_connect($host,$user,$password,$database);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

?>