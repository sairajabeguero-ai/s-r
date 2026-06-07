<?php

session_start();

$isLoggedIn = isset($_SESSION['user_id']);

?>



<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8" />

<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>Palku Shop</title>



<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">



<style>

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}



body {

    overflow-x: hidden;

    font-family: 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;

    background: linear-gradient(135deg, #4CAF50, #81C784, #C8E6C9);

    background-size: 300% 300%;

    animation: gradientMove 10s ease infinite, fadePage 0.8s ease;

}



/* TYPOGRAPHY IMPROVEMENTS */

h2 {

    font-size: 1.1rem;

    font-weight: 600;

    color: #1f1f1f;

    letter-spacing: 0.2px;

    margin-top: 6px;

}



p {

    font-size: 0.9rem;

    color: #4a4a4a;

    line-height: 1.4;

    text-align: center;

}



/* PRICE STYLE IMPROVED */

.productprice {

    text-align: center;

    font-weight: 700;

    font-size: 1rem;

    color: #1b5e20;

    margin-top: 6px;

    letter-spacing: 0.3px;

}



/* ANIMATIONS */

@keyframes fadePage {

    from { opacity: 0; transform: scale(0.98); }

    to { opacity: 1; transform: scale(1); }

}



@keyframes gradientMove {

    0% { background-position: 0% 50%; }

    50% { background-position: 100% 50%; }

    100% { background-position: 0% 50%; }

}



/* HEADER */

.header {

    position: fixed;

    top: 0;

    left: 0;

    width: 100%;

    background: rgba(255, 255, 255, 0.18);

    backdrop-filter: blur(16px);

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 16px 30px;

    z-index: 1000;

    border-bottom: 1px solid rgba(255,255,255,0.25);

    box-shadow: 0 10px 30px rgba(0,0,0,0.1);

    transition: 0.3s ease;

}



.header:hover {

    box-shadow: 0 15px 40px rgba(0,0,0,0.15);

    transform: translateY(-1px);

}



.header a {

    text-decoration: none;

    color: #1f1f1f;

    font-weight: 600;

    transition: 0.3s;

}



.header a:hover {

    color: #2e7d32;

    transform: translateY(-2px);

}



.header ul {

    display: flex;

    gap: 20px;

    align-items: center;

}



.header ul li {

    list-style: none;

    font-size: 0.95rem;

    font-weight: 500;

}



.header img {

    width: 55px;

    height: 55px;

    border-radius: 12px;

    transition: 0.3s;

}



.header img:hover {

    transform: rotate(6deg) scale(1.15);

}



/* MAIN */

.main {

    margin-top: 120px;

    display: flex;

    justify-content: center;

    flex-wrap: wrap;

    gap: 25px;

    padding: 20px;

}



/* PRODUCT CARD */

.product {

    width: calc((100% - 100px) / 5);

    min-width: 220px;

    min-height: 520px;

    padding: 22px;

    border-radius: 18px;

    background: rgba(255,255,255,0.95);

    box-shadow: 0 10px 30px rgba(0,0,0,0.08);

    display: flex;

    flex-direction: column;

    transition: 0.4s ease;

    opacity: 0;

    transform: translateY(40px) scale(0.95);

}



.product.show {

    opacity: 1;

    transform: translateY(0) scale(1);

    transition: 0.6s ease;

}



.product:hover {

    transform: translateY(-14px) scale(1.03);

    box-shadow: 0 25px 60px rgba(0,0,0,0.2);

}



/* IMAGE */

.product img {

    width: 140px;

    height: 140px;

    margin: 0 auto 15px;

    border-radius: 14px;

    object-fit: cover;

    cursor: pointer;

    transition: 0.4s ease;

}



.product img:hover {

    transform: scale(1.18) rotate(2deg);

}



/* BUTTONS */

.product a {

    display: block;

    text-align: center;

    text-decoration: none;

    padding: 12px;

    margin-top: 10px;

    border-radius: 12px;

    background: linear-gradient(135deg, #4CAF50, #66cc66);

    color: white;

    font-weight: 600;

    position: relative;

    overflow: hidden;

    transition: 0.3s;

    font-size: 0.95rem;

}



.product a:hover {

    transform: translateY(-2px);

}



/* TOASTS */

#cart-message, #warning-message {

    display: none;

    position: fixed;

    top: 20%;

    left: 50%;

    transform: translate(-50%, -20%);

    padding: 25px 50px;

    border-radius: 18px;

    font-size: 18px;

    font-weight: 700;

    color: #fff;

    z-index: 9999;

    animation: pop 0.4s ease;

}



@keyframes pop {

    from { transform: translate(-50%, -30%) scale(0.8); opacity: 0; }

    to { transform: translate(-50%, -20%) scale(1); opacity: 1; }

}



#cart-message { background: #1b5e20; }

#warning-message { background: #b71c1c; }



/* ABOUT */

.about-footer {

    width: 100%;

    display: flex;

    justify-content: center;

    padding: 30px 0;

}



.about-footer a {

    text-decoration: none;

    background: linear-gradient(135deg, #000000, #303030);

    color: white;

    padding: 12px 30px;

    border-radius: 12px;

    font-weight: 600;

    transition: 0.3s;

}



.about-footer a:hover {

    transform: scale(1.05);

}



/* FOOTER */

.footer {

    position: fixed;

    bottom: 15px;

    left: 50%;

    transform: translateX(-50%);

    background: rgba(255, 255, 255, 0.6);

    backdrop-filter: blur(8px);

    font-size: 14px;

    font-weight: 600;

    color: #2e7d32;

    padding: 10px 25px;

    border-radius: 12px;

    box-shadow: 0 -5px 20px rgba(0,0,0,0.15);

}

</style>

</head>



<body>



<div id="cart-message">✓ Item added to cart</div>

<div id="warning-message">⚠ You need to log in first</div>



<header class="header">

    <a href="index.php">🛍 Shop</a>



    <a href="index.php">

        <img src="productimg/palku.png" />

    </a>



    <nav>

        <ul>

            <?php if (!isset($_SESSION['user_id'])): ?>

                <li><a href="login.php">Login</a></li>

                <li><a href="register.php">Sign up</a></li>

            <?php else: ?>

                <li>Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></li>

                <li><a href="vieworder.php">Orders</a></li>

                <li><a href="login.php">Logout</a></li>

            <?php endif; ?>

        </ul>

    </nav>

</header>



<main class="main">



<div class="product">

    <img src="productimg/feds.jpg">

    <h2>Federick</h2>

    <p>lopit</p>

    <p class="productprice">₱500</p>

    <a href="product.php?id=1" class="buy-btn">Buy Now</a>

    <a href="#" onclick="showCartMessage(event)">Add to cart</a>

</div>



<div class="product">

    <img src="productimg/rovic.jpg">

    <h2>Rovic</h2>

    <p>lady boy</p>

    <p class="productprice">₱500</p>

    <a href="product.php?id=2" class="buy-btn">Buy Now</a>

    <a href="#" onclick="showCartMessage(event)">Add to cart</a>

</div>



<div class="product">

    <img src="productimg/simon.jpg">

    <h2>Simon</h2>

    <p>loading...</p>

    <p class="productprice">₱1500</p>

    <a href="product.php?id=3" class="buy-btn">Buy Now</a>

    <a href="#" onclick="showCartMessage(event)">Add to cart</a>

</div>



<div class="product">

    <img src="productimg/reven.jpg">

    <h2>Reven</h2>

    <p>Limited edition</p>

    <p class="productprice">₱1500</p>

    <a href="product.php?id=4" class="buy-btn">Buy Now</a>

    <a href="#" onclick="showCartMessage(event)">Add to cart</a>

</div>



<div class="product">

    <img src="productimg/pogi.jpg">

    <h2>Nakagat ng Ipis</h2>

    <p>kawawa naman</p>

    <p class="productprice">₱50</p>

    <a href="product.php?id=5" class="buy-btn">Buy Now</a>

    <a href="#" onclick="showCartMessage(event)">Add to cart</a>

</div>



</main>



<div class="about-footer">

    <a href="about.php">About Us</a>

</div>



<footer class="footer">

    Copyright S&R © 2026

</footer>



<script>

const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;



function showToast(id) {

    const el = document.getElementById(id);

    el.style.display = "block";

    setTimeout(() => el.style.display = "none", 1500);

}



function showCartMessage(event) {

    event.preventDefault();



    if (!isLoggedIn) {

        showToast("warning-message");

        setTimeout(() => window.location.href = "login.php", 1200);

        return;

    }



    showToast("cart-message");

}



document.querySelectorAll(".buy-btn").forEach(btn => {

    btn.addEventListener("click", function(e) {

        if (!isLoggedIn) {

            e.preventDefault();

            showToast("warning-message");

            setTimeout(() => window.location.href = "login.php", 1200);

        }

    });

});



const observer = new IntersectionObserver(entries => {

    entries.forEach(entry => {

        if (entry.isIntersecting) {

            entry.target.classList.add("show");

        }

    });

}, { threshold: 0.15 });



document.querySelectorAll(".product").forEach(p => observer.observe(p));

</script>



</body>

</html>