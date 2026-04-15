<?php
// (Optional) Database connection if needed later
$conn = mysqli_connect("localhost", "root", "", "test");
?>

<!DOCTYPE html>
<html>
<head>
<title>About Us</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(to right, #ff9a9e, #fad0c4);
}.header {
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
.main {
    min-height: calc(100vh - 160px);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* About Box */
.about-box {
    background: white;
    padding: 30px;
    width: 600px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
    text-align: center;
}

.about-box h2 {
    margin-bottom: 15px;
}

.about-box p {
    line-height: 1.6;
}

/* Footer */
.footer {
    background: black;
    color: white;
    text-align: center;
    padding: 15px;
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
<div class="main">
    <div class="about-box">
        <h2>About Us</h2>

        <p>
            Welcome to <b>Yummy Donuts</b> 🍩!  
            We are passionate about making fresh, delicious, and high-quality donuts 
            that bring happiness to your day.
        </p>

        <p>
            Our shop is located in Rajkot and we serve a variety of flavors including 
            chocolate, strawberry, vanilla, and many more.
        </p>

        <p>
            Our mission is to provide the best taste with the best quality and make 
            every customer smile 😊
        </p>
    </div>
</div>

<div class="footer">
    <p>Contact Us</p>
    <p>Mavdi Chowkdi, Rajkot</p>
    <p>Email: ppapaniya761@rku.ac.in</p>
    <p>Phone: +91 9510596144</p>
</div>

</body>
</html>  