<!DOCTYPE html>
<html>
<head>
<title>OTP Verification</title>
<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Poppins', sans-serif;
    }
    body{
        background: #fbf4eb;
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
    .container{
        height:90vh;
        display:flex;
        justify-content:center;
        align-items:center;
    }
    footer
    {
        background: black;
        color: white;
    }
    .card{
        width:350px;
        padding:30px;
        border-radius:20px;
        background: #FBD9E5;
        backdrop-filter: blur(15px);
        box-shadow:0 10px 30px #FBD9E5;
        text-align:center;
        color:white;
        animation: fadeIn 0.8s ease;
    }
    input[type="text"]{
        width:100%;
        padding:12px;
        margin:15px 0;
        border-radius:10px;
        border:none;
        outline:none;
        font-size:16px;
    }
    input:focus{
        box-shadow:0 0 10px #fff;
    }
    .btn{
        width:100%;
        padding:12px;
        margin:8px 0;
        border:none;
        border-radius:25px;
        background: #ff69b4;
        color: white;
        font-weight:bold;
        cursor:pointer;
        transition:0.3s;
    }
    .btn:hover{
        background:#ff1493;
        color:white;
        transform:translateY(-2px);
    }
    .success{
        color:#00ff88;
        margin-top:10px;
    }
    .error{
        color:#ff4d4d;
        margin-top:10px;
    }
    @keyframes fadeIn{
        from{
            opacity:0;
            transform:translateY(20px);
        }
        to{
            opacity:1;
            transform:translateY(0);
        }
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
<div class="card">
    <h2>🔐 OTP Verification</h2>
    <form method="post">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button class="btn" type="submit" name="generate">Generate OTP</button>
        <button class="btn" type="submit" name="verify">Verify OTP</button>
    </form>
<?php
session_start();
if(isset($_POST['generate'])){
    $otp = rand(100000,999999);
    $_SESSION['otp'] = $otp;
    echo "<p style='margin-top:10px;'>Your OTP: <b>$otp</b></p>";
}
if(isset($_POST['verify'])){
    $userOtp = $_POST['otp'];
    if(isset($_SESSION['otp']) && $userOtp == $_SESSION['otp']){
        echo "<p class='success'>✅ OTP Verified Successfully!</p>";
        unset($_SESSION['otp']);
    } else {
        echo "<p class='error'>❌ Invalid OTP. Try again.</p>";
    }
}
?>
</div>
</div>
<footer>
    <h3>Contact Us</h3>
    <p>Mavdi Chowkdi, Rajkot</p>
    <p>Email: ppapaniya761@rku.ac.in/p>
    <p>Phone: +91 9510596144</p>
    <p>© 2026 Yummy Donuts</p>
</footer>
</body>
</html>