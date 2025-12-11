<?php
$conn = mysqli_connect("localhost","root","","archride");

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>