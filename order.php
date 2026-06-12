<?php
session_start();//stores data across pages
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");//Checks out page with coupon system,delivery details,payment mode
    exit();
}
$username = $_SESSION['fullname'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">
<title>Place Order - Pizzora</title>
<link rel="stylesheet"href="style.css">
<link
href="https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:wght@300;400;500;600&display=swap"
rel="stylesheet">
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
<p class="tagline">Complete Your Order 🍕</p>
</div>
</div>

<div class="header-actions">
<div class="user-box">
Welcome,
<b>
<?php echo htmlspecialchars($username); ?>
</b>
</div>

<a href="logout.php">
<button class="logout-btn">Logout</button>
</a>
</div>
</header>

<div class="container">
<h2 class="section-title">Order Summary</h2>

<!-- ORDER SUMMARY -->
<div
id="order-summary"
style="
background:white;
padding:20px;
border-radius:12px;
margin-bottom:25px;
box-shadow:0 3px 15px rgba(0,0,0,0.1);
">
</div>

<!-- COUPON SECTION -->
<div
style="
background:#fff3cd;
padding:15px;
border-radius:10px;
margin-bottom:20px;
">
<h3>Available Coupons 🎟️</h3>
<p>PIZZA50 → ₹50 OFF</p>
<p>WELCOME100 → ₹100 OFF</p>
</div>

<form action="save_order.php"method="POST">
<input type="hidden"id="orderItems"name="order_items">
<input type="hidden"id="totalAmount"name="total_amount">
<input type="hidden"id="discountAmount"name="discount_amount"value="0">
<label>Full Name</label>
<input type="text"name="username"value="<?php echo htmlspecialchars($username); ?>"required>
<label>Mobile Number</label>
<input type="tel"name="mobile"pattern="[0-9]{10}"placeholder="Enter mobile number"required>
<label>Delivery Address</label>
<textarea name="address"rows="5"required></textarea>
<label>Coupon Code</label>
<input type="text"id="couponCode"placeholder="Enter Coupon">
<button type="button" onclick="applyCoupon()"> Apply Coupon</button>
<p id="couponMessage"></p>
<label>Payment Method</label>
<select name="payment"required>
<option value="">Select Payment Method</option>
<option value="Cash On Delivery">Cash On Delivery</option>
<option value="UPI">UPI</option>
<option value="Credit Card">Credit Card</option>
<option value="Debit Card">Debit Card</option>
</select>
<button type="submit">Confirm Order</button>
</form>
</div>
<footer>
<p>
© 2026 Pizzora.
All Rights Reserved.
</p>
</footer>
<script src="script.js"></script>
<script>
// =========================
// COUPON SYSTEM
// =========================
const couponInput =
document.getElementById(
"couponCode"
);
const couponMessage =
document.getElementById(
"couponMessage"
);
const totalInput =
document.getElementById(
"totalAmount"
);
const discountInput =
document.getElementById(
"discountAmount"
);

let originalTotal = 0;
// Read total from summary
setTimeout(() => {
    originalTotal =
    Number(
        totalInput.value
    );
}, 500);
couponInput.addEventListener(
"change",
() => {
    const code = couponInput.value.trim().toUpperCase();

    let discount = 0;
    if(code === "PIZZA50")
    {
        discount = 50;
        couponMessage.innerHTML =
        "₹50 Discount Applied ✅";
    }
    else if(
        code === "WELCOME100"
    )
    {
        discount = 100;
        couponMessage.innerHTML = "₹100 Discount Applied ✅";
    }
    else
    {
        couponMessage.innerHTML = "Invalid Coupon ❌";
    }
    discountInput.value = discount;
    const finalTotal = originalTotal - discount;
    if(finalTotal > 0)
    {
        totalInput.value =
        finalTotal;
    }
});
</script>
<script>
let discount = 0;
function applyCoupon()
{
    let code = document.getElementById("couponCode").value.toUpperCase();
    let msg = document.getElementById("couponMessage");
    if(code === "PIZZA50")
    {
        discount = 50;
        msg.innerHTML = "✅ ₹50 Discount Applied";
    }
    else if(code === "WELCOME100")
    {
        discount = 100;
        msg.innerHTML = "✅ ₹100 Discount Applied";
    }
    else
    {
        discount = 0;
        msg.innerHTML = "❌ Invalid Coupon";
    }
    calculateTotal();
}
</script>
<script>
function applyCoupon()
{
    let code = document.getElementById("couponCode").value.toUpperCase();
    let totalField = document.getElementById("totalAmount");
    let message = document.getElementById("couponMessage");
    let discountField = document.getElementById("discountAmount");
    let currentTotal = parseInt(totalField.value);
    let discount = 0;
    if(code === "PIZZA50")
    {
        discount = 50;
        message.innerHTML = "✅ ₹50 OFF Applied";
    }
    else if(code === "WELCOME100")
    {
        discount = 100;
        message.innerHTML = "✅ ₹100 OFF Applied";
    }
    else
    {
        message.innerHTML = "❌ Invalid Coupon";
        return;
    }
    totalField.value = currentTotal - discount;
    discountField.value = discount;
}
</script>
</body>
</html>