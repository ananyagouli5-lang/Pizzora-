// ===============================
// MOBILE MENU
// ===============================
const menuBtn = document.getElementById("menu-btn");
const navbar = document.getElementById("navbar");
if (menuBtn && navbar) {
    menuBtn.addEventListener("click", () => {
        navbar.classList.toggle("active");
    });
}
// ===============================
// DARK MODE
// ===============================
const themeBtn = document.getElementById("themeBtn");
if (themeBtn) {
    const savedTheme =
        localStorage.getItem("theme");
    if (savedTheme === "dark") {
        document.body.classList.add("dark");
    }
    themeBtn.addEventListener("click", () => {
        document.body.classList.toggle("dark");
        if (
            document.body.classList.contains("dark")
        ) {
            localStorage.setItem(
                "theme",
                "dark"
            );
        } else {
            localStorage.setItem(
                "theme",
                "light"
            );
        }
    });
}
// ===============================
// SEARCH PIZZA
// ===============================
const searchPizza = document.getElementById("searchPizza");
if (searchPizza) {
    searchPizza.addEventListener(
        "keyup",
        function () {
            let value =
            this.value.toLowerCase();
            document
            .querySelectorAll(".pizza")
            .forEach(card => {
                const name =
                card.querySelector("h3")
                .innerText
                .toLowerCase();
                if (
                    name.includes(value)
                ) {
                    card.style.display =
                    "block";
                } else {
                    card.style.display =
                    "none";
                }
            });
        }
    );
}
// ===============================
// CART SIDEBAR
// ===============================
const cartBtn = document.getElementById("cart-btn");
const closeCart = document.getElementById("close-cart");
const cartSidebar = document.getElementById("cart-sidebar");
if (cartBtn && cartSidebar) {
    cartBtn.addEventListener(
        "click",
        () => {
            cartSidebar.classList.add(
                "active"
            );
        }
    );
}
if (closeCart && cartSidebar) {
    closeCart.addEventListener(
        "click",
        () => {
            cartSidebar.classList.remove(
                "active"
            );
        }
    );
}
// ===============================
// CART STORAGE
// ===============================
let cart =
JSON.parse(
    localStorage.getItem("cart")
) || [];
// ===============================
// FAVORITES
// ===============================
let favorites =
JSON.parse(
    localStorage.getItem("favorites")
) || [];
document.querySelectorAll(".favorite-btn")
.forEach(button => {
    const pizzaName =
    button.closest(".pizza")
    .querySelector("h3").innerText;
    if(
        favorites.includes(
            pizzaName
        )
    ){
        button.classList.add(
            "favorite-active"
        );
    }
    button.addEventListener(
        "click",
        () => {
            if(
                favorites.includes(
                    pizzaName
                )
            ){
                favorites =
                favorites.filter(
                    item =>
                    item !== pizzaName
                );
                button.classList.remove(
                    "favorite-active"
                );
            }
            else{
                favorites.push(
                    pizzaName
                );
                button.classList.add(
                    "favorite-active"
                );
            }
            localStorage.setItem(
                "favorites",
                JSON.stringify(
                    favorites
                )
            );
        }
    );
});
// ===============================
// CART DOM
// ===============================
const cartItems = document.getElementById("cart-items");
const cartTotal = document.getElementById("cart-total");
const cartCount = document.getElementById("cart-count");
// ===============================
// SAVE CART
// ===============================
function saveCart() {
    localStorage.setItem(
        "cart",
        JSON.stringify(cart)
    );
}
// ===============================
// RENDER CART
// ===============================
function renderCart() {
    if (!cartItems) {
        updateCountOnly();
        return;
    }
    cartItems.innerHTML = "";
    let total = 0;
    let count = 0;
    cart.forEach(
        (item, index) => {
            total +=
            item.price *
            item.quantity;
            count +=
            item.quantity;
            const div =
            document.createElement(
                "div"
            );
            div.classList.add(
                "cart-item"
            );
            div.innerHTML = `
               <h4>${item.name}</h4>
<p>
Extra:
${item.topping}
</p>
<p>
₹${item.price}
</p>
                <div
                class="cart-controls">
                    <button
                    onclick=
                    "decreaseQty(${index})">
                    -
                    </button>
                    <span>
                        ${item.quantity}
                    </span>
                    <button
                    onclick=
                    "increaseQty(${index})">
                    +
                    </button>
                    <button
                    onclick=
                    "removeItem(${index})">
                    Remove
                    </button>
                </div>
            `;
            cartItems.appendChild(div);
        }
    );
    if (cartTotal) {
        cartTotal.textContent =
        total;
    }
    if (cartCount) {
        cartCount.textContent =
        count;
    }
}
// ===============================
// UPDATE COUNT
// ===============================
function updateCountOnly() {
    if (!cartCount) return;
    let count = 0;
    cart.forEach(item => {
        count +=
        item.quantity;
    });
    cartCount.textContent =
    count;
}
// ===============================
// ADD TO CART
// ===============================
document
.querySelectorAll(".add-cart")
.forEach(button => {
    button.addEventListener(
        "click",
        () => {
            const pizzaCard =
            button.closest(".pizza");
            const name =
            pizzaCard
            .querySelector("h3")
            .textContent
            .trim();
            console.log("Pizza Name =", name);
            let recentOrders =
            JSON.parse(
                localStorage.getItem("recentOrders")
            ) || [];
            recentOrders.push(name);

            localStorage.setItem(
                "recentOrders",
                JSON.stringify(recentOrders)
            );
            const basePrice =
            Number(
                pizzaCard
                .querySelector(".price")
                .innerText
                .replace("₹", "")
            );
            const toppingSelect =
            pizzaCard.querySelector(
                ".topping"
            );
            let toppingPrice = 0;
            let toppingText =
            "No Extra Topping";
            if (toppingSelect) {
                toppingPrice =
                Number(
                    toppingSelect.value
                );
                toppingText =
                toppingSelect.options[
                    toppingSelect
                    .selectedIndex
                ].text;
            }
            const finalPrice =
            basePrice +
            toppingPrice;
            const existing =
            cart.find(
                item =>
                item.name === name &&
                item.topping ===
                toppingText
            );
            if (existing) {
                existing.quantity++;
            } else {
                cart.push({
                    name: name,
                    price:
                    finalPrice,
                    topping:
                    toppingText,
                    quantity: 1
                });
            }
            localStorage.setItem(
                "lastOrder",
                name
            );
            saveCart();
            renderCart();
           alert(
name +
"\n" +
toppingText +
"\nAdded To Cart 🍕"
);
        }
    );
});
// ===============================
// QTY FUNCTIONS
// ===============================
function increaseQty(index) {
    cart[index].quantity++;
    saveCart();
    renderCart();
}
function decreaseQty(index) {
    cart[index].quantity--;
    if (
        cart[index].quantity <= 0
    ) {
        cart.splice(index, 1);
    }
    saveCart();
    renderCart();
}
function removeItem(index) {
    cart.splice(index, 1);
    saveCart();
    renderCart();
}
window.increaseQty = increaseQty;
window.decreaseQty = decreaseQty;
window.removeItem = removeItem;
// ===============================
// CHECKOUT
// ===============================
const checkoutBtn = document.getElementById("checkout-btn");
if (checkoutBtn) {
    checkoutBtn.addEventListener(
        "click",
        () => {
            if (
                cart.length === 0
            ) {
                alert(
                    "Your cart is empty!"
                );
                return;
            }
            window.location.href =
            "order.php";
        }
    );
}
// ===============================
// RECENT ORDER
// ===============================
const recentOrder = document.getElementById("recentOrder");
if(recentOrder)
{
    const recentOrders =
    JSON.parse(
        localStorage.getItem("recentOrders")
    ) || [];
    recentOrder.innerHTML =
    recentOrders.length > 0
    ? recentOrders.join("<br>")
    : "No recent orders";
}
// ===============================
// ORDER PAGE
// ===============================
const orderSummary = document.getElementById("order-summary");
if (orderSummary) {
    let total = 0;
    let orderData = [];
    cart.forEach(item => {
        const subtotal =
        item.price *
        item.quantity;
        total += subtotal;
        orderData.push(item);
        orderSummary.innerHTML += `
            <div
            style="
            display:flex;
            justify-content:space-between;
            margin-bottom:10px;
            ">
                <span>
                    ${item.name}
                    (${item.topping})
                    ×
                    ${item.quantity}
                </span>
                <span>
                    ₹${subtotal}
                </span>
            </div>
        `;
    });
    let delivery =
    total >= 300 ? 0 : 40;
    total += delivery;
    orderSummary.innerHTML += `
        <hr>
        <p>
        Delivery:
        ₹${delivery}
        </p>
        <h3>Total:₹${total}</h3>
        <p>
        Estimated Delivery:
        25-35 Minutes
        </p>
    `;
    const hiddenItems =
    document.getElementById(
        "orderItems"
    );
    const hiddenTotal =
    document.getElementById(
        "totalAmount"
    );
    if (hiddenItems) {
        hiddenItems.value =
        JSON.stringify(
            orderData
        );
    }
    if (hiddenTotal) {
        hiddenTotal.value =
        total;
    }
}
// ===============================
// SUCCESS PAGE
// ===============================
const successPage =
document.getElementById(
    "success-page"
);
if (successPage) {
    localStorage.removeItem(
        "cart"
    );
}
// ===============================
// INITIAL RENDER
// ===============================
// ===============================
// COUPON SYSTEM
// ===============================
let couponUsed = false;
function applyCoupon()
{
    if(couponUsed)
    {
        alert(
        "Coupon already applied!"
        );
        return;
    }
    const couponInput =
    document.getElementById(
    "couponCode"
    );
    const totalInput =
    document.getElementById(
    "totalAmount"
    );
    const message =
    document.getElementById(
    "couponMessage"
    );
    if(
        !couponInput ||
        !totalInput ||
        !message
    )
    {
        return;
    }
    const code =
    couponInput.value
    .trim()
    .toUpperCase();
    let discount = 0;
    if(code === "PIZZA50")
    {
        discount = 50;
    }
    else if(
        code === "WELCOME100"
    )
    {
        discount = 100;
    }
    else
    {
        message.innerHTML =
        "❌ Invalid Coupon";
        return;
    }
    let total =
    parseInt(
        totalInput.value
    );
    total = total - discount;
    if(total < 0)
    {
        total = 0;
    }
    totalInput.value = total;
    message.innerHTML = "✅ Coupon Applied";
    couponUsed = true;
}
renderCart();