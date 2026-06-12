<?php
session_start(); //Home page with menu and cart
$username = "Guest";
if(isset($_SESSION['fullname']))
{
    $username = $_SESSION['fullname'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">
<title>Pizzora - Order Delicious Pizza</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>
<header class="header">
<div class="logo-container">
<img src="https://cdn-icons-png.flaticon.com/512/3595/3595455.png"alt="Pizza Logo"class="logo">
<div>
<h1 class="brand-name">Pizzora</h1>
<p class="tagline">Hot, Fresh & Delivered Fast 🍕</p>
</div>
</div>

<div class="header-actions">
<button id="themeBtn">🌙</button>
<input type="text"id="searchPizza"placeholder="Search Pizza...">

<?php if(isset($_SESSION['user_id'])) { ?>
<div class="user-box">

Welcome,
<b><?php echo htmlspecialchars($username); ?></b>
</div>

<a href="logout.php">
<button class="logout-btn">Logout</button>
</a>

<?php } else { ?>
<a href="login.php">
<button class="logout-btn">Login</button>
</a>

<?php } ?>
<button id="menu-btn">☰</button>

<div class="cart-icon" id="cart-btn">
🛒 Cart
(
<span id="cart-count">0</span>
)
</div>
</div>
</header>

<nav id="navbar">
<a href="#">Home</a>
<a href="#veg">Veg Pizza</a>
<a href="#nonveg">Non Veg Pizza</a>
<a href="#dessert">Desserts</a>
<a href="order.php">Order</a>
</nav>

<div class="coupon-banner">
    🎉 Special Offers:
    <strong>PIZZA50</strong> - ₹50 OFF |
    <strong>WELCOME100</strong> - ₹100 OFF
</div>

<div id="recentOrderBox">
<h3>Recently Ordered</h3>
<p id="recentOrder">No recent order</p>
</div>

<div class="sticky-menu">

<a href="#veg">Veg Pizza</a>
<a href="#nonveg">Non Veg Pizza</a>
<a href="#dessert">Desserts</a>

</div>
<div id="cart-sidebar">
<div class="cart-header">
<h2>Your Cart</h2>
<button id="close-cart">✖</button>
</div>

<div id="cart-items"></div>
<div class="cart-footer">

<h3>Total:₹<span id="cart-total">0</span></h3>
<button id="checkout-btn">Place Order</button>
</div>
</div>

<div class="container">
<!-- VEG -->
<section>
<h2 id="veg"class="section-title">Veg Pizza</h2>

<div class="pizza-grid">
<div class="pizza">
<img src="https://cdn.colombia.com/gastronomia/2011/08/25/pizza-margarita-3684.jpg">
<h3>Margherita</h3>
<p class="price">₹199</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="40">Extra Cheese +₹40</option>
<option value="30">Mushroom +₹30</option>
<option value="25">Jalapeno +₹25</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>

<div class="pizza">
<img src="https://static.vecteezy.com/system/resources/previews/048/638/105/non_2x/rustic-style-pizza-with-varied-toppings-on-white-farmhouse-table-deep-brown-background-background-free-photo.jpg">
<h3>Farmhouse</h3>
<p class="price">₹299</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="40">Extra Cheese +₹40</option>
<option value="30">Mushroom +₹30</option>
<option value="25">Jalapeno +₹25</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>

<div class="pizza">
<img src="https://tse2.mm.bing.net/th/id/OIP.vKNcCdIkDz7XoDmtJM-6JgHaE8?pid=Api&h=220&P=0">
<h3>Peppy Paneer</h3>
<p class="price">₹249</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="40">Extra Cheese +₹40</option>
<option value="30">Mushroom +₹30</option>
<option value="25">Jalapeno +₹25</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>

<div class="pizza">
<img src="https://tse1.mm.bing.net/th/id/OIP.7EwaAAWjLpKQdhK2Di9sgwHaEK?pid=Api&P=0&h=220">
<h3>Cheese Corn</h3>
<p class="price">₹189</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="40">Extra Cheese +₹40</option>
<option value="30">Mushroom +₹30</option>
<option value="25">Jalapeno +₹25</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>
</div>

</section><!-- NON VEG --><section>

<h2 id="nonveg"class="section-title">Non Veg Pizza</h2>

<div class="pizza-grid">
<div class="pizza">
<img src="https://preview.redd.it/chicken-dominator-form-dominos-pizza-v0-3e12ma6u7xkc1.jpeg?auto=webp&s=8f94c0eceea9d77241accee05d73f31d63f2ce77">
<h3>Chicken Dominator</h3>
<p class="price">₹399</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="40">Extra Cheese +₹40</option>
<option value="30">Mushroom +₹30</option>
<option value="25">Jalapeno +₹25</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>

<div class="pizza">
<img src="https://withnora.com/wp-content/uploads/2025/07/best-bbq-chicken-pizza-recipe.png">
<h3>Pepper BBQ Chicken</h3>
<p class="price">₹349</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="40">Extra Cheese +₹40</option>
<option value="30">Mushroom +₹30</option>
<option value="25">Jalapeno +₹25</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>

<div class="pizza">
<img src="https://tse4.mm.bing.net/th/id/OIP.sqG2x-UogVf6Qrl9x5DMtQHaE7?pid=Api&h=220&P=0">
<h3>Chicken Sausage</h3>
<p class="price">₹299</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="40">Extra Cheese +₹40</option>
<option value="30">Mushroom +₹30</option>
<option value="25">Jalapeno +₹25</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>
</div>

</section><!-- DESSERTS --><section>

<h2 id="dessert"class="section-title">Desserts</h2>

<div class="pizza-grid">
<div class="pizza">
<img src="https://insanelygoodrecipes.com/wp-content/uploads/2024/12/Lava-Cake-5.jpg">
<h3>Choco Lava Cake</h3>
<p class="price">₹99</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="20">Extra Chocolate +₹20</option>
<option value="25">Chocolate Syrup +₹25</option>
<option value="30">Ice Cream +₹30</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>

<div class="pizza">
<img src="https://nationaltoday.com/wp-content/uploads/2020/01/chocolatecake-1.jpg">
<h3>Chocolate Cake</h3>
<p class="price">₹149</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="20">Extra Chocolate +₹20</option>
<option value="25">Chocolate Syrup +₹25</option>
<option value="30">Ice Cream +₹30</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>

<div class="pizza">
<img src="https://recipesfinds.com/wp-content/uploads/2025/05/Butterscotch-Mousse.webp">
<h3>Butterscotch Mousse</h3>
<p class="price">₹109</p>
<select class="topping">
<option value="0">No Extra Topping</option>
<option value="20">Extra Chocolate +₹20</option>
<option value="25">Chocolate Syrup +₹25</option>
<option value="30">Ice Cream +₹30</option>
</select>
<button class="favorite-btn">❤️ Favorite</button>
<button class="add-cart">Order Now</button>
</div>
</div>

</section>
</div>
<footer>
<p>
© 2026 Pizzora.
All Rights Reserved.
</p>
</footer>
<script src="script.js"></script>
</body>
</html>