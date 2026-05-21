<?php
session_start();
include 'db.php';

$customer_name = $_POST['customer_name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$food_name = $_POST['food_name'];
$quantity = $_POST['quantity'];
$total_price = $_POST['price'];

$sql = "INSERT INTO orders
(customer_name, phone, address, food_name, quantity, total_price)

VALUES

('$customer_name',
'$phone',
'$address',
'$food_name',
'$quantity',
'$total_price')";

mysqli_query($conn, $sql);

/* CLEAR CART */

unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Order Bill</title>

    <link rel="stylesheet" href="style.css">

    <style>

        body{

            background:#071426;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
            padding:30px;

        }

        .bill-container{

            width:95%;
            max-width:1200px;
            background:#13294b;
            border-radius:30px;
            padding:60px;
            box-shadow:0 15px 45px rgba(0,0,0,0.4);

        }

        .bill-title{

            text-align:center;
            color:#f8f4e3;
            font-size:70px;
            margin-bottom:40px;

        }

        .bill-info{

            margin-top:30px;

        }

        .bill-info h2{

            color:#f8f4e3;
            font-size:35px;
            margin-bottom:15px;

        }

        .bill-info p{

            color:white;
            font-size:28px;
            margin-bottom:25px;
            line-height:1.6;

        }

        .thank-you{

            text-align:center;
            margin-top:50px;
            font-size:45px;
            color:#f8f4e3;
            font-weight:bold;

        }

        .home-btn{

            text-align:center;
            margin-top:40px;

        }

        .home-btn button{

            padding:18px 45px;
            font-size:22px;
            border:none;
            border-radius:15px;
            background:#f8f4e3;
            color:#13294b;
            font-weight:bold;
            cursor:pointer;

        }

        .home-btn button:hover{

            transform:scale(1.05);

        }

    </style>

</head>

<body>

<div class="bill-container">

    <div class="bill-title">

        🧾 Order Bill

    </div>

    <div class="bill-info">

        <h2>Customer Name</h2>

        <p>

            <?php echo $customer_name; ?>

        </p>

        <h2>Phone Number</h2>

        <p>

            <?php echo $phone; ?>

        </p>

        <h2>Delivery Address</h2>

        <p>

            <?php echo $address; ?>

        </p>

        <h2>Order Type</h2>

        <p>

            Multiple Food Items

        </p>

        <h2>Total Amount</h2>

        <p>

            ₹<?php echo $total_price; ?>

        </p>

    </div>

    <div class="thank-you">

        Thank You Visit Again!!!

    </div>

    <div class="home-btn">

        <a href="index.php">

            <button>

                Back To Home

            </button>

        </a>

    </div>

</div>

</body>

</html>