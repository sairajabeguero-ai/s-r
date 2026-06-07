<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = urlencode($_POST["name"]);
    $amount = urlencode($_POST["amount"]);
    $method = urlencode($_POST["method"]);

    // redirect to checkoutslip.php with data
    header("Location: checkoutslip.php?name=$name&amount=$amount&method=$method");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modern Payment Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #4CAF50, #81C784, #C8E6C9);
        }

        .card {
            width: 520px;
            max-width: 95%;
            background: #fff;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.25);
        }

        h2 {
            margin-bottom: 24px;
            text-align: center;
            color: #333;
        }

        label {
            font-size: 13px;
            color: #444;
        }

        input, select {
            width: 100%;
            padding: 14px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        button:hover {
            transform: translateY(-2px);
        }

        .back-btn {
            display: inline-block;
            width: 100%;
            text-align: center;
            margin-top: 10px;
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            color: #667eea;
            border: 2px solid #667eea;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.25);
        }

        .footer {
            text-align: center;
            margin-top: 12px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>

<body>

<div class="card">

    <h2>💳 Payment Form</h2>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Amount (₱)</label>
        <input type="number" name="amount" required>

        <label>Payment Method</label>
        <select name="method">
            <option>GCash</option>
            <option>Cash</option>
            <option>PayPal</option>
        </select>

        <button type="submit">Pay Now</button>
    </form>

    <a href="index.php" class="back-btn">← Cancel</a>

    <div class="footer">
        Secure demo payment page
    </div>

</div>

</body>
</html>