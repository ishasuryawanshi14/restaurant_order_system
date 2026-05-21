<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

    <h2>Welcome <?php echo $_SESSION['user_name']; ?></h2>

    <div>
        <a href="cart.php">Cart</a>
        <a href="order.php">Orders</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

<!-- MAIN HEADING -->

<h1 class="main-heading">🍽️ Foodie Restaurant</h1>

<p class="sub-heading">
    Luxury dining experience inspired by premium hotel menus
</p>


<!-- BREAKFAST MENU -->

<h2 class="menu-title">🌞 Breakfast Menu</h2>

<div class="food-container">

    <div class="food-card">

        <h2>🥞 Pancake Delight</h2>
        <h3>₹220</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Pancake Delight">
            <input type="hidden" name="price" value="220">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>☕ Premium Cold Coffee</h2>
        <h3>₹180</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Premium Cold Coffee">
            <input type="hidden" name="price" value="180">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🧇 Belgian Waffles</h2>
        <h3>₹250</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Belgian Waffles">
            <input type="hidden" name="price" value="250">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🥪 Cheese Sandwich</h2>
        <h3>₹170</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Cheese Sandwich">
            <input type="hidden" name="price" value="170">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>

</div>


<!-- LUNCH MENU -->

<h2 class="menu-title">🍱 Lunch Menu</h2>

<div class="food-container">

    <div class="food-card">

        <h2>🍕 Margherita Pizza</h2>
        <h3>₹320</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Margherita Pizza">
            <input type="hidden" name="price" value="320">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🍝 Alfredo Pasta</h2>
        <h3>₹290</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Alfredo Pasta">
            <input type="hidden" name="price" value="290">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🍚 Schezwan Fried Rice</h2>
        <h3>₹260</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Schezwan Fried Rice">
            <input type="hidden" name="price" value="260">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🌯 Paneer Tikka Roll</h2>
        <h3>₹240</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Paneer Tikka Roll">
            <input type="hidden" name="price" value="240">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🍲 Veg Lasagna</h2>
        <h3>₹380</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Veg Lasagna">
            <input type="hidden" name="price" value="380">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>

</div>


<!-- DINNER MENU -->

<h2 class="menu-title">🌙 Dinner Menu</h2>

<div class="food-container">

    <div class="food-card">

        <h2>🍜 Hakka Noodles</h2>
        <h3>₹280</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Hakka Noodles">
            <input type="hidden" name="price" value="280">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🍛 Paneer Butter Masala</h2>
        <h3>₹350</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Paneer Butter Masala">
            <input type="hidden" name="price" value="350">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🥘 Veg Biryani</h2>
        <h3>₹300</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Veg Biryani">
            <input type="hidden" name="price" value="300">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🍲 Dal Makhani</h2>
        <h3>₹270</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Dal Makhani">
            <input type="hidden" name="price" value="270">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>


    <div class="food-card">

        <h2>🥗 Caesar Salad</h2>
        <h3>₹230</h3>

        <form action="add_to_cart.php" method="POST">

            <input type="hidden" name="food_name" value="Caesar Salad">
            <input type="hidden" name="price" value="230">

            <button type="submit" name="add_cart">
                Add To Cart
            </button>

        </form>

    </div>

</div>

</body>
</html>