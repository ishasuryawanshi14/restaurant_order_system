<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$grand_total = 0;

/* SAVE ORDERS INTO DATABASE */

foreach($_SESSION['cart'] as $item){

    $food_name = $item['food_name'];
    $price = $item['price'];
    $quantity = $item['quantity'];

    $total = $price * $quantity;

    $check_sql = "SELECT * FROM orders 
                  WHERE user_id='$user_id'
                  AND food_name='$food_name'
                  AND price='$price'
                  AND quantity='$quantity'
                  AND total='$total'";

    $check_result = mysqli_query($conn, $check_sql);

    if(mysqli_num_rows($check_result) == 0){

        $sql = "INSERT INTO orders(user_id, food_name, price, quantity, total)
                VALUES('$user_id','$food_name','$price','$quantity','$total')";

        mysqli_query($conn, $sql);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>

    <style>

        body{
            margin:0;
            padding:0;
            background:#001f5b;
            font-family:Arial;
            color:white;
        }

        .container{
            width:80%;
            margin:auto;
            padding-top:30px;
        }

        h1{
            font-size:80px;
            margin-bottom:25px;
        }

        .invoice-box{
            background:white;
            color:black;
            padding:35px;
            border-radius:20px;
        }

        h2{
            font-size:40px;
            margin-bottom:30px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table th{
            background:#0b2c6b;
            color:white;
            padding:18px;
            font-size:24px;
        }

        table td{
            padding:18px;
            text-align:center;
            border:1px solid #ddd;
            font-size:22px;
        }

        .grand-total{
            text-align:right;
            font-size:35px;
            font-weight:bold;
            margin-top:25px;
        }

        .btn{
            display:inline-block;
            margin-top:35px;
            padding:18px 40px;
            background:#0b2c6b;
            color:white;
            text-decoration:none;
            border:none;
            border-radius:40px;
            font-size:24px;
            cursor:pointer;
            margin-right:15px;
        }

        .btn:hover{
            background:#163d8f;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Invoice</h1>

    <div class="invoice-box">

        <h2>Order Placed Successfully ✅</h2>

        <table>

            <tr>
                <th>Food</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>

            <?php

            foreach($_SESSION['cart'] as $item){

                $food = $item['food_name'];
                $price = $item['price'];
                $quantity = $item['quantity'];

                $total = $price * $quantity;

                $grand_total += $total;

                echo "
                <tr>
                    <td>$food</td>
                    <td>₹$price</td>
                    <td>$quantity</td>
                    <td>₹$total</td>
                </tr>
                ";
            }

            ?>

        </table>

        <div class="grand-total">
            Grand Total : ₹<?php echo $grand_total; ?>
        </div>

        <button onclick="window.print()" class="btn">
            Print Invoice
        </button>

        <a href="dashboard.php" class="btn">
            ← Order More
        </a>

    </div>

</div>

</body>
</html>

<?php
unset($_SESSION['cart']);
?>