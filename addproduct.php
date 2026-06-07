<?php
session_start();

$file = "products.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$products = json_decode(file_get_contents($file), true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $price = htmlspecialchars($_POST["price"]);
    $desc = htmlspecialchars($_POST["description"]);

    if ($name && $price) {
        $newProduct = [
            "name" => $name,
            "price" => $price,
            "description" => $desc,
            "time" => date("Y-m-d H:i:s")
        ];

        $products[] = $newProduct;

        file_put_contents($file, json_encode($products, JSON_PRETTY_PRINT));

        $_SESSION["msg"] = "Product added successfully!";
        header("Location: addproduct.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Product Manager</title>

<style>

/* GREEN BACKGROUND */
body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #4CAF50, #81C784, #C8E6C9);
    color: white;

    /* ✨ page fade-in */
    animation: fadePage 0.8s ease-in-out;
}

@keyframes fadePage {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* HERO */
.hero {
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    background: rgba(0,0,0,0.15);
    backdrop-filter: blur(10px);

    /* ✨ slide in */
    animation: heroDrop 0.8s ease;
}

@keyframes heroDrop {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.hero::after {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    background: rgba(255,255,255,0.25);
    border-radius: 50%;
    filter: blur(35px);
    top: -60px;
    right: 20%;
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(18px); }
}

.hero-content {
    text-align: center;
    z-index: 2;
}

.hero h1 {
    font-size: 38px;
    margin: 0;
}

.hero p {
    opacity: 0.9;
}

/* CONTAINER */
.container {
    width: 92%;
    max-width: 1000px;
    margin: -40px auto 60px;
}

/* FORM */
.form-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding: 22px;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    margin-bottom: 30px;
    border: 1px solid rgba(255,255,255,0.2);

    /* ✨ form animation */
    animation: fadeUp 0.6s ease;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

input, textarea {
    width: 100%;
    padding: 14px;
    margin-top: 12px;
    border-radius: 12px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.9);
    color: #111;
    box-sizing: border-box;
    transition: 0.3s;
}

input:focus, textarea:focus {
    transform: scale(1.02);
    box-shadow: 0 0 12px rgba(0,168,107,0.4);
}

/* BUTTONS */
.btn-row {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.primary-btn {
    flex: 1;
    padding: 14px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(90deg, #111, #333);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.primary-btn:hover {
    transform: scale(1.05);
}

.primary-btn:active {
    transform: scale(0.97);
}

.back-btn {
    flex: 1;
    padding: 14px;
    border-radius: 12px;
    border: none;
    background: rgba(0,0,0,0.4);
    color: white;
    cursor: pointer;
    transition: 0.2s;
}

.back-btn:hover {
    background: rgba(0,0,0,0.6);
}

.back-btn:active {
    transform: scale(0.97);
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(14px);
    padding: 18px;
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    transition: 0.3s ease;

    /* ✨ card animation */
    animation: cardPop 0.6s ease forwards;
    opacity: 0;
}

/* stagger effect */
.card:nth-child(1) { animation-delay: 0.05s; }
.card:nth-child(2) { animation-delay: 0.1s; }
.card:nth-child(3) { animation-delay: 0.15s; }
.card:nth-child(4) { animation-delay: 0.2s; }
.card:nth-child(5) { animation-delay: 0.25s; }

@keyframes cardPop {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 12px 30px rgba(0,0,0,0.3);
}

.price {
    color: #fff700;
    font-weight: bold;
    font-size: 18px;
}

.desc {
    opacity: 0.9;
}

</style>
</head>

<body>

<div class="hero">
    <div class="hero-content">
        <h1>📦 Product Manager</h1>
        <p>Add and manage your products in a clean modern system</p>
    </div>
</div>

<div class="container">

    <?php if (isset($_SESSION["msg"])): ?>
        <div class="msg">
            <?= $_SESSION["msg"]; unset($_SESSION["msg"]); ?>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <h2>➕ Add New Product</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="number" name="price" placeholder="Price (₱)" required>
            <textarea name="description" placeholder="Product Description"></textarea>

            <div class="btn-row">
                <button type="submit" class="primary-btn">Add Product</button>

                <!-- FIXED BACK BUTTON -->
                <button type="button" class="back-btn"
                    onclick="window.location.href='admin/dashboard.php'">
                    ← Back
                </button>
            </div>
        </form>
    </div>

    <div class="grid">
        <?php foreach (array_reverse($products) as $p): ?>
            <div class="card">
                <h3><?= $p["name"] ?></h3>
                <p class="price">₱<?= $p["price"] ?></p>
                <p class="desc"><?= $p["description"] ?></p>
                <small>🕒 <?= $p["time"] ?></small>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>