<?php
session_start();

$products = [
    1 => [
        "name" => "Federick",
        "price" => 500,
        "image" => "productimg/feds.jpg",
        "desc" => "ey ang angas"
    ],
    2 => [
        "name" => "rovic",
        "price" => 500,
        "image" => "productimg/rovic.jpg",
        "desc" => "ey ang angas"
    ],
    3 => [
        "name" => "Simon",
        "price" => 1500,
        "image" => "productimg/simon.jpg",
        "desc" => "ey ang angas"
    ],
    4 => [
        "name" => "Reven",
        "price" => 1500,
        "image" => "productimg/reven.jpg",
        "desc" => "ey ang angas"
    ],
    5 => [
        "name" => "Nakagat ng ipis",
        "price" => 50,
        "image" => "productimg/pogi.jpg",
        "desc" => "ey ang angas"
    ]
];

$id = $_GET['id'] ?? null;

if (!$id || !isset($products[$id])) {
    echo "<h2 style='text-align:center;margin-top:50px;font-family:Arial;'>Product not found</h2>";
    exit;
}

$product = $products[$id];
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $product['name']; ?></title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f5f7fa, #e4efe9);
    color: #1f2937;
    animation: pageFade 0.8s ease;
}

@keyframes pageFade {
    from { opacity: 0; transform: scale(0.98); }
    to { opacity: 1; transform: scale(1); }
}

.navbar {
    position: sticky;
    top: 0;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(10px);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}

.logo {
    font-weight: 700;
    font-size: 20px;
    color: #16a34a;
}

.back-btn {
    position: fixed;
    top: 80px;
    left: 20px;
    padding: 10px 16px;
    border-radius: 999px;
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(10px);
    color: #16a34a;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 3000;
}

.popup {
    background: white;
    padding: 30px 40px;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: popScale 0.3s ease;
    min-width: 260px;
}

@keyframes popScale {
    from { transform: scale(0.7); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.popup h2 {
    margin: 0;
    font-size: 20px;
    color: #16a34a;
}

.popup p {
    margin-top: 8px;
    font-size: 14px;
    color: #555;
}

.container {
    max-width: 1100px;
    margin: 60px auto;
    padding: 20px;
}

.product-box {
    background: rgba(255,255,255,0.9);
    border-radius: 24px;
    padding: 35px;
    display: flex;
    gap: 40px;
    align-items: center;
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
}

.product-box img {
    width: 380px;
    height: 380px;
    object-fit: cover;
    border-radius: 20px;
}

.price {
    font-size: 30px;
    font-weight: 700;
    color: #16a34a;
}

.btn {
    display: inline-block;
    margin-top: 25px;
    padding: 14px 22px;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
}

.buy {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: white;
}

.cart {
    background: white;
    border: 2px solid #22c55e;
    color: #16a34a;
    margin-left: 10px;
}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">🛍 PalkuShop</div>
</div>

<a href="index.php" class="back-btn">← Back to Home</a>

<div class="container">

    <div class="product-box">

        <img src="<?php echo $product['image']; ?>" alt="product">

        <div class="info">

            <h1><?php echo $product['name']; ?></h1>

            <p><?php echo $product['desc']; ?></p>

            <div class="price">
                ₱<?php echo number_format($product['price']); ?>
            </div>

            <a href="checkout.php?id=<?php echo $id; ?>" class="btn buy">
                Buy Now
            </a>

            <a href="cart.php?id=<?php echo $id; ?>" 
               class="btn cart"
               onclick="showPopup(event, this.href)">
                Add to Cart
            </a>

        </div>

    </div>

</div>

<div class="overlay" id="overlay">
    <div class="popup">
        <h2 id="popupTitle">🛒 Added to Cart</h2>
        <p id="popupText">Redirecting...</p>
    </div>
</div>

<script>
function showPopup(event, url) {
    event.preventDefault();

    const overlay = document.getElementById("overlay");
    const title = document.getElementById("popupTitle");
    const text = document.getElementById("popupText");

    overlay.style.display = "flex";

    title.textContent = "🛒 Added to Cart";
    text.textContent = "Processing...";

    setTimeout(() => {
        title.textContent = "✅ Success!";
        text.textContent = "Item has been successfully added";
    }, 900);

    setTimeout(() => {
        window.location.href = "";
    }, 1000);
}
</script>

</body>
</html>