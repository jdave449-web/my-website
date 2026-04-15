<?php
// You can add database connection here later if needed
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donuts Shop</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #fff8f0;
        }   

        header {
            background-color: #ff6f61;
            color: white;
            padding: 15px;
            text-align: center;
        }

        nav {
            background-color: #ff3b2f;
            padding: 10px;
            text-align: center;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;  
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .hero {
            text-align: center;
            padding: 50px;
            background: url('donut.jpg') no-repeat center;
            background-size: cover;
            color: black;
        }

        .hero h1 {
            font-size: 50px;
        }

        .section {
            padding: 40px;
            text-align: center;
        }

        .donuts {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            padding: 20px;
            width: 200px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        .card img {
            width: 100%;
            border-radius: 10px;
        }

        footer{
            background: black;
            color: white;
            text-align: center;
            text-decoration: none !important;
        }
        footer a{
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <h1>🍩 Donuts Delight</h1>
    <p>Fresh & Tasty Donuts Everyday</p>
</header>

<nav>
    <a href="#">Home</a>
    <a href="#">Menu</a>
    <a href="#">Order</a>
    <a href="#">Contact</a>
</nav>

<div class="hero">
    <h1>Welcome to Donuts World</h1>
    <p>Sweetness in Every Bite 😋</p>
</div>

<div class="section">
    <h2>Our Popular Donuts</h2>

    <div class="donuts">

        <div class="card">
            <img src="Images&Logos/donut2.jpeg" alt="Chocolate Donut">
            <h3>Chocolate Donut</h3>
            <p>₹50</p>
        </div>

        <div class="card">
            <img src="Images&Logos/donuts3.jpeg" alt="Strawberry Donut">
            <h3>Strawberry Donut</h3>
            <p>₹60</p>
        </div>

        <div class="card">
            <img src="Images&Logos/donuts4.jpeg" alt="Vanilla Donut">
            <h3>Vanilla Donut</h3>
            <p>₹55</p>
        </div>

    </div>
</div>

<div class="section">
    <h2>Order Now</h2>
    <p>Click below to order your favorite donuts!</p>
    <a href="order.php">
</div>

<!-- FOOTER -->
<footer>
    <h3>Contact Us</h3>
    <p>Mavdi Chowkdi, Rajkot</p>
    <p>Email: ppapaniya761@rku.ac.in/p>
    <p>Phone: +91 9510596144</p>


    <p>© 2026 Yummy Donuts</p>
</footer>
</body>
</html>