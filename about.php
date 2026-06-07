<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - Palku Shop</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    min-height:100vh;
    background: linear-gradient(135deg, #4CAF50, #81C784, #C8E6C9);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.about-container{
    max-width:900px;
    background:#fff;
    padding:50px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
    animation:fadeIn 1s ease;
}

.logo{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:50%;
    margin-bottom:20px;
    border:5px solid #4CAF50;
}

h1{
    color:#2E7D32;
    margin-bottom:20px;
    font-size:40px;
}

.company-name{
    color:#4CAF50;
    font-size:22px;
    margin-bottom:20px;
    font-weight:bold;
}

p{
    color:#555;
    line-height:1.8;
    font-size:18px;
    margin-bottom:20px;
}

.features{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
    margin-top:30px;
}

.card{
    background:#f8f8f8;
    padding:20px;
    width:220px;
    border-radius:12px;
    transition:0.3s;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.card:hover{
    transform:translateY(-8px);
    background:#E8F5E9;
}

.card h3{
    color:#2E7D32;
    margin-bottom:10px;
}

.back-btn{
    display:inline-block;
    margin-top:30px;
    text-decoration:none;
    background:#4CAF50;
    color:white;
    padding:12px 25px;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.back-btn:hover{
    background:#2E7D32;
    transform:translateY(-3px);
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@media(max-width:768px){
    .about-container{
        padding:30px;
    }

    h1{
        font-size:32px;
    }
}
</style>
</head>
<body>

<div class="about-container">

    <img src="productimg/palku.png" alt="Palku Logo" class="logo">

    <div class="company-name">Palku Shop</div>

    <p>
        Welcome to Palku Shop! We are committed to providing quality
        products at affordable prices while delivering excellent customer
        service and a smooth online shopping experience.
    </p>

    <p>
        Our mission is to connect customers with products they love,
        ensuring convenience, reliability, and satisfaction in every
        purchase.
    </p>

    <div class="features">
        <div class="card">
            <h3>🌟 Quality</h3>
            <p>Carefully selected products with trusted quality.</p>
        </div>

        <div class="card">
            <h3>🚚 Fast Service</h3>
            <p>Quick and reliable order processing.</p>
        </div>

        <div class="card">
            <h3>💚 Customer Care</h3>
            <p>Your satisfaction is our highest priority.</p>
        </div>
    </div>

    <a href="index.php" class="back-btn">← Back to Shop</a>

</div>

</body>
</html>