<!-- Place your shop logo in the same folder and name it: logo.png -->

<?php
include "db.php";

$message = "";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = "user";

    $check_name = "SELECT * FROM users WHERE name = '$name'";
    $name_result = mysqli_query($conn, $check_name);

    $check_email = "SELECT * FROM users WHERE email = '$email'";
    $email_result = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($name_result) > 0) {
        $message = "Name is already used. Please choose another name.";
    } elseif (mysqli_num_rows($email_result) > 0) {
        $message = "This email is already registered!";
    } else {
        $sql = "INSERT INTO users (name, email, password, phone, address, role)
                VALUES ('$name', '$email', '$password', '$phone', '$address', '$role')";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            $message = "Registered Successfully!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #4CAF50, #81C784, #C8E6C9);
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 500px;
        }

        .registerdiv {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            text-align: center;
            animation: fadeUp 0.8s ease;
        }

        .logo {
            width: 110px;
            height: 110px;
            object-fit: contain;
            margin-bottom: 20px;
            border-radius: 50%;
            border: 4px solid #4CAF50;
            padding: 8px;
            background: #fff;
            box-shadow: 0 6px 15px rgba(76, 175, 80, 0.2);
        }

        h2 {
            color: #2e7d32;
            margin-bottom: 10px;
            font-size: 32px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-weight: bold;
            background: #e8f5e9;
            color: #2e7d32;
            font-size: 14px;
        }

        .error {
            background: #ffebee;
            color: #c62828;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            text-align: left;
        }

        form h5 {
            color: #444;
            font-size: 13px;
            margin-top: 5px;
            margin-bottom: 3px;
        }

        input,
        textarea {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #dcdcdc;
            border-radius: 30px;
            outline: none;
            font-size: 15px;
            transition: 0.3s ease;
        }

        textarea {
            border-radius: 20px;
            min-height: 100px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 8px rgba(76, 175, 80, 0.2);
        }

        input[type="submit"] {
            margin-top: 10px;
            background: linear-gradient(135deg, #4CAF50, #43A047);
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
            text-align: center;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
        }

        .login-text {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #555;
        }

        .login-text a {
            color: #2e7d32;
            text-decoration: none;
            font-weight: bold;
        }

        .login-text a:hover {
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
            .registerdiv {
                padding: 30px 20px;
            }

            h2 {
                font-size: 26px;
            }

            .logo {
                width: 90px;
                height: 90px;
            }
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="registerdiv">

        <img src="productimg/palku.png" alt="Shop Logo" class="logo">

        <h2>Create Account</h2>
        <p class="subtitle">Register to start shopping</p>

        <?php if ($message != "") { ?>
            <div class="message <?php echo ($message == 'Registered Successfully!') ? '' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form action="register.php" method="post">
            <h5>ENTER YOUR NAME</h5>
            <input type="text" name="name" placeholder="Enter your Name here" required>

            <h5>ENTER YOUR EMAIL</h5>
            <input type="email" name="email" placeholder="Enter your Email here" required>

            <h5>ENTER YOUR PASSWORD</h5>
            <input type="password" name="password" placeholder="Enter your Password here" required>

            <h5>ENTER YOUR PHONE NUMBER</h5>
            <input type="tel" name="phone" placeholder="Enter your Phone here" required>

            <h5>ENTER YOUR ADDRESS</h5>
            <textarea name="address" placeholder="Enter your Address here" required></textarea>

            <input type="submit" name="submit" value="Sign Up">
        </form>

        <p class="login-text">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>
</div>

</body>
</html>