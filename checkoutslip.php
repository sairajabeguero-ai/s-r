<?php
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';
$product = $_POST['product'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$price = $_POST['price'] ?? '';

$showSlip = $_SERVER['REQUEST_METHOD'] === 'POST'
    && $name !== ''
    && $email !== ''
    && $address !== ''
    && $product !== ''
    && $quantity !== ''
    && $price !== '';

$total = (float)$quantity * (float)$price;
$date = date("F d, Y - h:i A");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout Slip</title>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, sans-serif;
        background: linear-gradient(135deg, #4CAF50, #66BB6A, #A5D6A7);
        margin: 0;
        padding: 20px;
        color: #0f172a;
    }

    .container {
        max-width: 650px;
        margin: auto;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        padding: 30px;
        border-radius: 18px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        border: 1px solid rgba(255,255,255,0.4);
    }

    h2 {
        text-align: center;
        margin-bottom: 5px;
        font-size: 26px;
        color: #14532d;
    }

    .date {
        text-align: center;
        font-size: 13px;
        color: #166534;
        margin-bottom: 25px;
    }

    .form {
        margin-bottom: 25px;
        padding: 18px;
        background: rgba(255,255,255,0.35);
        border-radius: 14px;
        border: 1px solid rgba(255,255,255,0.5);
    }

    input {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 12px;
        margin: 6px 0;
        border-radius: 10px;
        border: 1px solid rgba(0,0,0,0.18);
        background: rgba(255,255,255,0.85);
        color: #0f172a;
        outline: none;
    }

    input:focus {
        border: 1px solid #22c55e;
        box-shadow: 0 0 10px rgba(34,197,94,0.35);
    }

    button, .btn {
        width: 100%;
        padding: 12px;
        margin-top: 12px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        font-weight: bold;
        color: white;
        display: block;
        text-align: center;
        text-decoration: none;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease;
    }

    button {
        background: linear-gradient(135deg, #22c55e, #15803d);
    }

    .btn {
        background: linear-gradient(135deg, #16a34a, #166534);
    }

    button:hover, .btn:hover {
        transform: translateY(-2px);
    }

    button::before, .btn::before {
        content: "";
        position: absolute;
        top: 0;
        left: -75%;
        width: 50%;
        height: 100%;
        background: rgba(255,255,255,0.25);
        transform: skewX(-25deg);
    }

    button:hover::before, .btn:hover::before {
        animation: shine 0.8s ease;
    }

    @keyframes shine {
        100% {
            left: 130%;
        }
    }

    .box {
        border-top: 1px solid rgba(0,0,0,0.1);
        padding-top: 15px;
    }

    .row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px dashed rgba(0,0,0,0.15);
        font-size: 14px;
    }

    .label {
        font-weight: 600;
        color: #14532d;
    }

    .total {
        margin-top: 18px;
        font-size: 20px;
        font-weight: bold;
        text-align: right;
        color: #14532d;
    }
</style>

</head>

<body>

<div class="container">

    <h2>Checkout Slip</h2>
    <div class="date"><?= $date ?></div>

    <form method="POST" class="form">
        <input type="text" name="name" placeholder="Customer Name" value="<?= htmlspecialchars($name) ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>" required>
        <input type="text" name="address" placeholder="Address" value="<?= htmlspecialchars($address) ?>" required>
        <input type="text" name="product" placeholder="Product Name" value="<?= htmlspecialchars($product) ?>" required>
        <input type="number" name="quantity" placeholder="Quantity" value="<?= htmlspecialchars($quantity) ?>" required>
        <input type="number" name="price" placeholder="Price per item" value="<?= htmlspecialchars($price) ?>" required>
        <button type="submit">Generate Slip</button>
    </form>

    <?php if ($showSlip): ?>
    <div class="box">
        <div class="row"><span class="label">Name:</span> <span><?= htmlspecialchars($name) ?></span></div>
        <div class="row"><span class="label">Email:</span> <span><?= htmlspecialchars($email) ?></span></div>
        <div class="row"><span class="label">Address:</span> <span><?= htmlspecialchars($address) ?></span></div>
        <div class="row"><span class="label">Product:</span> <span><?= htmlspecialchars($product) ?></span></div>
        <div class="row"><span class="label">Quantity:</span> <span><?= (int)$quantity ?></span></div>
        <div class="row"><span class="label">Price:</span> <span>₱<?= number_format((float)$price, 2) ?></span></div>
    </div>

    <div class="total">
        Total: ₱<?= number_format($total, 2) ?>
    </div>

    <a href="#" onclick="window.print()" class="btn">Print Receipt</a>
    <?php endif; ?>

</div>

</body>
</html>