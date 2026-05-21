<?php
include 'db.php';

if(isset($_POST['signup'])){

    $first_name = $_POST['first_name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $age = $_POST['age'];
    $dob = $_POST['dob'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users
    (first_name, surname, email, phone, address, age, dob, password)
    VALUES
    ('$first_name','$surname','$email','$phone','$address','$age','$dob','$hashed_password')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Signup Successful'); window.location='login.php';</script>";
    } else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <link rel="stylesheet" href="style.css">

    <style>

        .login-btn{
            display:inline-block;
            margin-top:20px;
            background:#0b2c6b;
            color:white;
            padding:15px 35px;
            text-decoration:none;
            border-radius:40px;
            font-size:22px;
        }

        .login-btn:hover{
            background:#163d8f;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>Create Account</h1>

    <form method="POST">

        <input type="text" name="first_name" placeholder="First Name" required>

        <input type="text" name="surname" placeholder="Surname" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="text" name="phone" placeholder="Phone Number" required>

        <textarea name="address" placeholder="Address" required></textarea>

        <input type="number" name="age" placeholder="Age" required>

        <input type="date" name="dob" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="signup">
            Signup
        </button>

    </form>

    <br>

    <a href="login.php" class="login-btn">
        Already Have Account? Login
    </a>

</div>

</body>
</html>