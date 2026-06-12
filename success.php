<?php
session_start();
$username =
isset($_SESSION['fullname'])
? $_SESSION['fullname']
: "Customer";

$orderTotal =
isset($_SESSION['last_order_total'])
? $_SESSION['last_order_total']
: 0;

$discount =
isset($_SESSION['last_discount'])
? $_SESSION['last_discount']
: 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"content="width=device-width, initial-scale=1.0">
<title>Order Successful - Pizzora</title>
<link rel="stylesheet"href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:wght@300;400;500;600&display=swap"rel="stylesheet">

<style>
.rating-box{
    margin-top:30px;
}
.star{
    font-size:35px;
    cursor:pointer;
    color:#ccc;
    transition:0.3s;
}
.star.active{
    color:gold;
}
.order-info{
    margin-top:20px;
    line-height:2;
}
.delivery-time{
    background:#fff3cd;
    padding:15px;
    border-radius:10px;
    margin-top:20px;
    font-weight:600;
}
.home-btn{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
}
</style>
</head>

<body>
<header class="header">
<div class="logo-container">
<img
src="https://cdn-icons-png.flaticon.com/512/3595/3595455.png"
alt="Pizza Logo"
class="logo">
<div>

<h1 class="brand-name">Pizzora</h1>

<p class="tagline">Order Confirmed 🎉</p>
</div>
</div>
</header>

<div class="container">
<div id="success-page"class="success-box">
<h1>🎉 Order Placed Successfully!</h1>
<p>
Thank you for ordering from
<b>Pizzora</b>
🍕
</p>
<div class="order-info">

<p>👤 Customer:
<b>
<?php echo htmlspecialchars($username); ?>
</b>
</p>

<p>💰 Final Amount:
<b>
₹<?php echo htmlspecialchars($orderTotal); ?>
</b>
</p>

<p>🎟️ Discount Applied:
<b>
₹<?php echo htmlspecialchars($discount); ?>
</b>
</p>
</div>

<div class="delivery-time">
🚚 Estimated Delivery Time:
25 - 35 Minutes
</div>

<div class="rating-box">
<h3>Rate Your Experience</h3>
<br>
<span class="star">★</span>
<span class="star">★</span>
<span class="star">★</span>
<span class="star">★</span>
<span class="star">★</span>
<p id="ratingText"style="margin-top:15px;">
No rating selected
</p>
</div>

<a
href="index.php"
class="home-btn">
<button>Back To Home</button>
</a>
</div>
</div>

<footer>
<p>
© 2026 Pizzora.
All Rights Reserved.
</p>
</footer>

<script>
// =====================
// CLEAR CART
// =====================
localStorage.removeItem("cart");
// =====================
// STAR RATING
// =====================
const stars = document.querySelectorAll(".star");
const ratingText = document.getElementById("ratingText");
stars.forEach(
(star,index)=>{
    star.addEventListener(
    "click",
    ()=>{
        stars.forEach(
        s=>s.classList.remove("active"
        ));
        for(let i=0;i<=index;i++)
        {
            stars[i].classList.add("active");
        }
        ratingText.innerHTML = "You rated "+ (index+1)+" star(s) ⭐";
        localStorage.setItem("rating",index+1
        );
    });
});
</script>
</body>
</html>