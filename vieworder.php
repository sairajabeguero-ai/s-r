<?php
session_start();

$products = [
    1 => ["name" => "Simon", "price" => 500, "qty" => 1],
    2 => ["name" => "reven", "price" => 500, "qty" => 1],
    3 => ["name" => "Jorie", "price" => 1500, "qty" => 5],
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [1, 2, 3];
}

$cart = $_SESSION['cart'];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>View Order</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
    color: #1f2937;
}

.container {
    max-width: 900px;
    margin: 50px auto;
    padding: 20px;
}

h2 {
    text-align: center;
    font-size: 34px;
    margin-bottom: 30px;
    color: #1b5e20;
}

.order-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 18px 20px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: all 0.25s ease;
    border-left: 6px solid #4caf50;
}

.order-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.12);
}

.item-name {
    font-size: 18px;
    font-weight: 700;
    color: #111827;
}

.sub {
    font-size: 13px;
    color: #6b7280;
    margin-top: 5px;
}

.badge {
    background: #4caf50;
    color: white;
    padding: 4px 10px;
    font-size: 12px;
    border-radius: 999px;
    margin-left: 10px;
}

.price {
    font-size: 18px;
    font-weight: bold;
    color: #16a34a;
    transition: 0.3s;
}

.order-card:hover .price {
    transform: scale(1.08);
}

.total-box {
    margin-top: 25px;
    padding: 22px;
    border-radius: 16px;
    background: linear-gradient(135deg, #4caf50, #2e7d32);
    color: white;
    font-size: 22px;
    font-weight: bold;
    text-align: right;
    box-shadow: 0 10px 25px rgba(76,175,80,0.35);
    transition: 0.3s ease;
}

.total-box:hover {
    transform: scale(1.02);
}

.back {
    margin-top: 25px;
    text-align: center;
}

/* BACK BUTTON STYLE */
.back-btn {
    display: inline-block;
    padding: 12px 24px;
    background: white;
    color: #2e7d32;
    text-decoration: none;
    font-weight: 600;
    border-radius: 12px;
    border: 2px solid #4caf50;
    transition: 0.3s ease;
    cursor: pointer;
}

.back-btn:hover {
    background: #4caf50;
    color: white;
    transform: translateY(-3px);
}

/* Animation */
.order-card {
    animation: fadeIn 0.4s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

</head>

<body>

<div class="container">

    <h2>🛒 Order Summary</h2>

    <?php foreach ($cart as $id): ?>
        <?php if (isset($products[$id])): ?>
            <?php
                $item = $products[$id];
                $subtotal = $item['price'] * $item['qty'];
                $total += $subtotal;
            ?>

            <div class="order-card">
                <div>
                    <div class="item-name">
                        <?php echo $item['name']; ?>
                        <span class="badge">x<?php echo $item['qty']; ?></span>
                    </div>
                    <div class="sub">
                        Quantity: <?php echo $item['qty']; ?>
                    </div>
                </div>

                <div class="price">
                    ₱<?php echo number_format($subtotal); ?>
                </div>
            </div>

        <?php endif; ?>
    <?php endforeach; ?>

    <div class="total-box">
        Total: ₱<?php echo number_format($total); ?>
    </div>

    <div class="back">
        <!-- BACK TO PREVIOUS PAGE -->
        <a class="back-btn" href="javascript:history.back()">← Back</a>
    </div>

</div>

</body>
</html>