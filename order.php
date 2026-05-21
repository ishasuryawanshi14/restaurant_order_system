<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>My Orders</h1>

<table border="1" cellpadding="10">

<tr>
    <th>Food</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
</tr>

<?php

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){

        echo "
        <tr>
            <td>{$row['food_name']}</td>
            <td>₹{$row['price']}</td>
            <td>{$row['quantity']}</td>
            <td>₹{$row['total']}</td>
        </tr>
        ";
    }

}else{

    echo "
    <tr>
        <td colspan='4'>No Orders Found</td>
    </tr>
    ";
}
?>

</table>

<br><br>

<a href="dashboard.php">
    <button class="back-btn">
        ← Back to order
    </button>
</a>

</div>

</body>
</html>