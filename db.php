<?php
$conn = mysqli_connect("localhost", "root", "", "foodie_restaurant");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>