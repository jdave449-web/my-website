<?php
$conn = mysqli_connect("localhost", "root", "", "test");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['send'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact (name, email, message) 
            VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Message Sent Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>

<style>
body {
    margin: 0;
    font-family: Arial;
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
.main {
    min-height: calc(100vh - 140px);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Form box */
.contact-box {
    background: white;
    padding: 30px;
    width: 400px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
    text-align: center;
}

input, textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
}

button {
    width: 100%;
    padding: 10px;
    background: #ff5e62;
    color: white;
    border: none;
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
    <div class="contact-box">
        <h2>Contact Us</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="Enter Name" required>
            <input type="email" name="email" placeholder="Enter Email" required>
            <textarea name="message" placeholder="Enter Message" required></textarea>

            <button type="submit" name="send">Send Message</button>
        </form>
    </div>
</div>

<div class="footer">
    <p>Mavdi Chowkdi, Rajkot</p>
    <p>Email: ppapaniya761@rku.ac.in</p>
    <p>Phone: +91 9510596144</p>
</div>

</body>
</html>  