<?php
include 'db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM orders WHERE id='$id'";

    mysqli_query($conn, $sql);
}

header("Location: admin.php");
exit();
?>