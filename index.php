<?php 
session_start(); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Donuts App</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #ffe6f0;
        }
        .header {
            background: hotpink;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        .header h2 {
            margin: 0;
        }
        .header .btns a {
            text-decoration: none !important;
            background: white;
            color: hotpink;
            padding: 8px 15px;
            margin-left: 10px;
            border-radius: 5px;
            font-weight: bold;
        }

        nav a {
            color: white;              
            text-decoration: none;     
            margin: 0 10px;
            font-weight: bold;
        }
        
        nav a:hover{
            color: yellow;
        }
        
        .container {
            text-align: center;
            margin-top: 50px;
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
        
        .container img {
            width: 300px;
            border-radius: 15px;
        }
        
        .contact-top {
            background: rgb(240, 116, 182);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 60px;
        }
        
        .left-small {
            font-size: 14px;
            color: #555;
        }
        
        .contact-title h1 {
            font-size: 60px;
            font-weight: 500;
            margin: 0;
            border-bottom: 3px solid ;
            display: inline-block;
            padding-bottom: 5px;
        }
        
        .circle-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            cursor: pointer;
        }
        
        .contact-bottom {
            background: rgb(240, 116, 182);
            color: #fff;
            display: flex;
            justify-content: space-between;
            padding: 60px;
        }
        
        .agency h2 {
            font-size: 28px;
        }
        
        .location,
        .newsletter {
            max-width: 250px;
        }
        
        .location h4,
        .newsletter h4 {
            margin-bottom: 15px;
        }
        
        .location p,
        .newsletter p {
            font-size: 14px;
            line-height: 1.6;
        }
        
        .link {
            cursor: pointer;
        }
    </style>

</head>
<body>
<div class="header">
    <h2>🍩 Donuts Shop</h2>
    <header>
    <center>
        <nav>
            <a href="login.php">Login</a>
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="order.php">Order Now</a>
            <a href="about.php">About Us</a>
            <a href="contact.php">Contact</a>
        </nav>
    </center>
</header>
    <div class="btns">
        <a href="login.php">Login</a>
        <a href="otp.php">OTP</a>
    </div>
</div>
<div class="container">
    <h1>Welcome to Donuts World 🍩</h1>
    <img src="Images&Logos/donut1.jpeg" alt="Donut Image">
    <a href="menu.php">
    <p>Fresh & Delicious Donuts 😍</p>
</div>
<footer>
    <h3><a href="#">Contact Us</a></h3>
    <p><a href="#">Mavdi Chowkdi, Rajkot</a></p>
    <p><a href="#">Email: ppapaniya761@rku.ac.in</a></p>
    <p><a href="#">Phone: +91 9510596144</a></p>
    <p><a href="#">© 2026 Yummy Donuts</a></p>
</footer>
</body>
</html>