<!DOCTYPE html>
<html>
<head>
<title>Donuts</title>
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

    
    .container{
        background:white;
        padding:30px;
        border-radius:20px;
        width:350px;
        text-align:center;
        box-shadow:0 10px 25px rgba(0,0,0,0.2);
        margin:auto;
        animation: fadeIn 0.8s ease-in-out;
    }

    h2, h1{
        color:#333;
        margin-bottom:20px;
    }

    input{
        width:100%;
        padding:12px;
        margin:10px 0;
        border-radius:10px;
        border:1px solid #ccc;
        outline:none;
        transition:0.3s;
        font-size:15px;
    }

    input:focus{
        border-color:hotpink;
        box-shadow:0 0 8px rgba(255,105,180,0.5);
    }

    button{
        width:100%;
        padding:12px;
        border:none;
        background: linear-gradient(to right, hotpink, deeppink);
        color:white;
        font-size:16px;
        border-radius:25px;
        cursor:pointer;
        margin-top:10px;
        transition:0.3s;
        box-shadow:0 5px 15px rgba(0,0,0,0.2);
    }

    button:hover{
        transform: translateY(-2px);
        box-shadow:0 8px 20px rgba(0,0,0,0.3);
        background: linear-gradient(to right, deeppink, hotpink);
    }

    .success{
        color:green;
        margin-bottom:15px;
        font-weight:bold;
    }

    @keyframes fadeIn{
    from{
        opacity:0;
        transform: translateY(20px);
    }
    to{
        opacity:1;
        transform: translateY(0);
    }
}

    @media(max-width:500px){
    .container{
        width:90%;
    }
    
    nav a{
        padding:6px 10px;
        margin:0 5px;
        font-size:14px;
    }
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
        text-decoration: underline;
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
<br><br><br><br><br><br><br><br>

<div class="container">
    <h2>Place Your Order</h2>
    <?php
    if(isset($_POST['submit'])) {
        echo "<div class='success'>🎉 Your order successfully placed!</div>";
    }
    ?>
    <form method="post">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="number" name="qty" placeholder="Quantity" min="1" required>
        <button type="submit" name="submit">Place Order</button>
    </form>
</div>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<footer>
    <h3><a href="#">Contact Us</a></h3>
    <p><a href="#">Mavdi Chowkdi, Rajkot</a></p>
    <p><a href="#">Email: ppapaniya761@rku.ac.in</a></p>
    <p><a href="#">Phone: +91 9510596144</a></p>
    <p><a href="#">© 2026 Yummy Donuts</a></p>
</footer>
</body>
</html>