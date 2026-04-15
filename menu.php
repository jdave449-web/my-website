<!DOCTYPE html>
<html>
<head>
  <title>Menu - Yummy Donuts Shop</title>
  <link rel="stylesheet" href="r.css">
  <style>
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
        .nav-menu a{
            color: white;
            font-weight:bold;
            text-decoration:none;
            margin: 0 15px; 
        }
        .nav-login a{
            text-decoration: none;
            background-color: white;
            border-radius: 10px;
            padding: 10px;
            margin: 10px;
        }
        .nav-login{
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        .nav-login a{
            text-align: center;
        }
        .nav-login a:hover{
            color :  rgb(253, 131, 131);
        }
    button{
      padding: 12px 20px;
      margin: 10px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s; 
    }
    .buy-btn{
      background-color: #28a745;
      color: white;
    }
    .buy-btn:hover{
      background-color: #218838;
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
    form{
        position: absolute;
        right: 50px;
        top: 200px;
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

  <section class="menu-section">
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts3.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Kitkat Donuts</h3>
        <p>Rs.100</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts4.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Caramel Sprinkle</h3>
        <p>Rs.110</p>
        <button class="buy-btn"><b>Buy Now</b></button>
        
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts5.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Rainbow Sprinkle</h3>
        <p>Rs.120</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts6.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Chocolate Sprinkle</h3>
        <p>RS.130</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts7.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Cream Filled</h3>
        <p>Rs.140</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts8.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Jelly Donuts</h3>
        <p>Rs.150</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts9.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Strawberry Filled</h3>
        <p>Rs.160</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts10.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Custrad Filled</h3>
        <p>Rs.170</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts11.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Chocolate Filled</h3>
        <p>Rs.180</p>
        <button class="buy-btn"><b>Buy Now</b></button>
        </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts12.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Vanilla Frosted</h3>
        <p>Rs.190</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts13.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Plain Donuts</h3>
        <p>Rs.210</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts14.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Sugar Donuts</h3>
        <p>Rs.220</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts15.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Chocolate Donuts</h3>
        <p>Rs.230</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts16.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Glazed Donuts</h3>
        <p>Rs.240</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts17.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Vanilla Filled Donuts</h3>
        <p>Rs.250</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts18.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Oreo Donuts</h3>
        <p>Rs.260</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts19.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Nutella Donuts</h3>
        <p>Rs.270</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts20.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Red Velvet Donuts</h3>
        <p>Rs.280</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts21.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Blueberry Donuts</h3>
        <p>Rs.290</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts22.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Double Chocolate Donuts</h3>
        <p>Rs.300</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts23.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Choco Lava Donuts</h3>
        <p>Rs.310</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts24.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Dark Chocolates Bliss Donuts</h3>
        <p>Rs.320</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts25.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Chocolate Fudge Donuts</h3>
        <p>Rs.330</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts26.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Choco Crunch Donuts</h3>
        <p>Rs.340</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
    <div class="menu-item">
      <a href="order.php">
        <img src="Images&Logos/donuts27.jpeg" alt="Donuts" width="300px" height="300px">
        <h3>Belgian Chocolate Donuts</h3>
        <p>Rs.350</p>
        <button class="buy-btn"><b>Buy Now</b></button>
      </a>
    </div>
</section>
<footer>
    <h3>Contact Us</h3>
    <p>Mavdi Chowkdi, Rajkot</p>
    <p>Email: ppapaniya761@rku.ac.in/p>
    <p>Phone: +91 9510596144</p>
    <p>© 2026 Yummy Donuts</p>
</footer>
</body>
</html>