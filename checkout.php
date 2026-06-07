<?php
session_start();

// Get the previous page (referrer)
$backUrl = "product.php"; // fallback default

if (!empty($_SERVER['HTTP_REFERER'])) {
    $backUrl = $_SERVER['HTTP_REFERER'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle at top, #e0e7ff, #f8fafc);
            overflow: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: #6366f1;
            filter: blur(120px);
            opacity: 0.25;
            top: -100px;
            left: -100px;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(30px); }
        }

        .card {
            width: 100%;
            max-width: 520px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.12);
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.01);
            transition: 0.4s ease;
            box-shadow: 0 30px 70px rgba(0,0,0,0.18);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            font-size: 28px;
            color: #111827;
            margin-bottom: 10px;
        }

        p {
            color: #6b7280;
            font-size: 15px;
            margin-top: 10px;
        }

        .message {
            margin: 15px 0 25px;
            padding: 14px;
            border-radius: 14px;
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: #166534;
            font-weight: 600;
            border: 1px solid #86efac;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 14px 22px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.35);
        }

        .back-btn {
            display: inline-block;
            margin-top: 12px;
            padding: 12px 18px;
            background: #e5e7eb;
            color: #111827;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s ease;
        }

        .back-btn:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

<div class="card">

    <h2>Secure Checkout</h2>

    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='message'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    ?>

    <p>Complete your payment safely and securely.</p>

    <a href="payment.php" class="btn">Continue Payment</a>

    <a href="<?php echo htmlspecialchars($backUrl); ?>" class="back-btn">
        ← Back
    </a>

</div>

</body>
</html>