<?php
include 'db.php';

$sql = "SELECT * FROM orders ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#001f5b;
            color:white;
            padding:30px;
        }

        h1{
            text-align:center;
            font-size:70px;
            margin-bottom:40px;
            color:#f5f0df;
        }

        .table-box{
            width:95%;
            margin:auto;
            background:#14284d;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 0 25px rgba(0,0,0,0.4);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#f5f0df;
            color:#0b234d;
            padding:25px;
            font-size:20px;
        }

        table td{
            padding:35px 20px;
            text-align:center;
            font-size:18px;
            border-bottom:1px solid rgba(255,255,255,0.08);
            color:white;
        }

        .delete-btn{
            background:#f5f0df;
            color:#0b234d;
            padding:15px 35px;
            text-decoration:none;
            border-radius:40px;
            font-size:18px;
            font-weight:bold;
            display:inline-block;
        }

        .delete-btn:hover{
            background:white;
        }

    </style>

</head>

<body>

<h1>📋 Admin Order Panel</h1>

<div class="table-box">

<table>

<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Food</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['user_id']; ?></td>

    <td><?php echo $row['food_name']; ?></td>

    <td>₹<?php echo $row['price']; ?></td>

    <td><?php echo $row['quantity']; ?></td>

    <td>₹<?php echo $row['total']; ?></td>

    <td>
        <a 
        href="delete_order.php?id=<?php echo $row['id']; ?>" 
        class="delete-btn"
        onclick="return confirm('Are you sure you want to delete this order?')"
        >
            Delete
        </a>
    </td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>