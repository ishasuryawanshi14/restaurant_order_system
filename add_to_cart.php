<?php
session_start();

if(isset($_POST['add_cart'])){

    $food_name = $_POST['food_name'];
    $price = $_POST['price'];

    $_SESSION['cart'][] = [
        'food_name' => $food_name,
        'price' => $price,
        'quantity' => 1
    ];

    header("Location: cart.php");
    exit();
}
?>