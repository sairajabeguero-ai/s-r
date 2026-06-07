<?php
session_start(); 
include "db.php";

$message = "";

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if ($row['password'] == $password) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_role'] = $row['role'];

            $message = "Logged in successfully!";

            if ($_SESSION['user_role'] == "admin") {
                header("Location: admin/dashboard.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }

        } else {
            $message = "Wrong password!";
        }

    } else {
        $message = "Email not found!";
    }

    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #4CAF50, #81C784, #C8E6C9);
        }

        .login-container {
            width: 100%;
            max-width: 600px;
            padding: 20px;
        }

        .login {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            text-align: center;
            animation: fadeUp 0.8s ease;
        }

        .login h2 {
            color: #2e7d32;
            margin-bottom: 10px;
            font-size: 32px;
        }

        .login p.subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 14px;
            background: #e8f5e9;
            color: #2e7d32;
        }

        .error {
            background: #ffebee;
            color: #c62828;
        }

        .login input {
            width: 100%;
            padding: 14px 20px;
            margin-bottom: 15px;
            border: 2px solid #dcdcdc;
            border-radius: 30px;
            outline: none;
            font-size: 15px;
            transition: 0.3s ease;
        }

        .login input:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 8px rgba(76, 175, 80, 0.2);
        }

        .login input[type="submit"] {
            background: linear-gradient(135deg, #4CAF50, #43A047);
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .login input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
        }

        .login .register-text {
            margin-top: 20px;
            font-size: 14px;
            color: #555;
        }

        .login .register-text a {
            color: #2e7d32;
            text-decoration: none;
            font-weight: bold;
        }

        .login .register-text a:hover {
            text-decoration: underline;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .login {
                padding: 30px 20px;
            }

            .login h2 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login">
        <h2>Welcome Back</h2>
        <p class="subtitle">Login to your account</p>

        <?php if ($message != "") { ?>
            <div class="message <?php echo ($message == 'Logged in successfully!') ? '' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form action="login.php" method="post">
            <input
                type="email"
                name="email"
                placeholder="Enter your Email here"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Enter your Password here"
                required
            >

            <input
                type="submit"
                name="submit"
                value="Login"
            >

            <p class="register-text">
                Don't have an account yet?
                <a href="register.php">Sign Up</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>