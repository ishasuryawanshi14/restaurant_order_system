<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <link rel="stylesheet" href="style.css">

    <style>

        .delete-btn{
            background:red;
            color:white;
            padding:8px 15px;
            text-decoration:none;
            border-radius:8px;
            font-size:16px;
        }

        .delete-btn:hover{
            background:darkred;
        }

    </style>

</head>
<body>

<div class="container">

<h1>Your Cart</h1>

<table border="1" cellpadding="10">

<tr>
    <th>Food</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php

$total = 0;

if(isset($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $key => $item){

        $sub_total = $item['price'] * $item['quantity'];

        $total += $sub_total;

        echo "
        <tr>
            <td>{$item['food_name']}</td>

            <td>₹{$item['price']}</td>

            <td>{$item['quantity']}</td>

            <td>₹{$sub_total}</td>

            <td>
                <a href='remove_order.php?index=$key' class='delete-btn'>
                    Delete
                </a>
            </td>
        </tr>
        ";
    }
}
?>

<tr>
    <td colspan="4"><b>Grand Total</b></td>

    <td><b>₹<?php echo $total; ?></b></td>
</tr>

</table>

<br><br>

<a href="dashboard.php">
    <button class="back-btn">
        ← Add More Meals
    </button>
</a>

<br><br>

<a href="checkout.php" class="checkout-btn">
    Proceed To Checkout
</a>

</div>

</body>
</html>