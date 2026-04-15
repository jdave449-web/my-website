<?php
session_start();

if(isset($_SESSION['otp_verified'])) {
    header("Location: welcome.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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
            width:320px; margin:auto; background:white;
            padding:20px; margin-top:60px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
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
        input, button {
            width:100%; padding:10px; margin:8px 0;
        }
        button { background:green; color:white; border:none; }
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
<br><br><br><br><br>
<div class="container">
    <h3>Login</h3>

    <form method="post">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>
<br><br><br><br><br><br><br><br><br><br><br><br>
<footer>
    <h3><a href="#">Contact Us</a></h3>
    <p><a href="#">Mavdi Chowkdi, Rajkot</a></p>
    <p><a href="#">Email: ppapaniya761@rku.ac.in</a></p>
    <p><a href="#">Phone: +91 9510596144</a></p>
    <p><a href="#">© 2026 Yummy Donuts</a></p>
</footer>

</body>
</html>

<?php
if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    header("Location: otp.php");
    exit();
   
    if($username == "admin" && $password == "1234") {

        $_SESSION['user'] = $username;

       
        $_SESSION['otp'] = rand(1000,9999);

       
        echo "<script>alert('OTP: ".$_SESSION['otp']."');</script>";

   
        header("Location: otp.php");
        exit();

    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>