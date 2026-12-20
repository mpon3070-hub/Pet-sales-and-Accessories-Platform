```php
<?php 
 
session_start(); 
 
if (!isset($_SESSION["user_id"])) { 
    header("Location: login.php"); 
    exit(); 
} 
 
$user_name = $_SESSION["user_name"] ?? "User"; 
$user_email = $_SESSION["user_email"] ?? ""; 
 
?> 
 
<!DOCTYPE html> 
 
<html lang="en"> 
 
<head> 
 
<meta charset="UTF-8"> 
 
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
 
<title>User Dashboard</title> 
 
<style> 
 
/* ========================= 
   RESET 
========================= */ 
 
* { 
    margin: 0; 
    padding: 0; 
    box-sizing: border-box; 
} 
 
 
/* ========================= 
   BODY 
========================= */ 
 
body { 
    font-family: Arial, sans-serif; 
    background: #f1f5f9; 
    color: #1e293b; 
} 
 
 
/* ========================= 
   NAVBAR 
========================= */ 
 
.navbar { 
    height: 72px; 
    background: #1e3a8a; 
    display: flex; 
    align-items: center; 
    justify-content: space-between; 
    padding: 0 45px; 
    color: white; 
    box-shadow: 0 4px 15px rgba(30, 58, 138, 0.20); 
} 
 
.logo { 
    font-size: 26px; 
    font-weight: bold; 
    color: white; 
} 
 
.logo span { 
    color: #93c5fd; 
} 
 
.nav-links { 
    display: flex; 
    gap: 24px; 
    align-items: center; 
} 
 
.nav-links a { 
    color: white; 
    text-decoration: none; 
    font-size: 15px; 
    font-weight: 500; 
    transition: 0.3s; 
} 
 
.nav-links a:hover { 
    color: #bfdbfe; 
} 
 
 
/* ========================= 
   LOGOUT 
========================= */ 
 
.logout { 
    background: #dc2626; 
    padding: 10px 18px; 
    border-radius: 7px; 
} 
 
.logout:hover { 
    background: #b91c1c !important; 
    color: white !important; 
} 
 
 
/* ========================= 
   MAIN CONTAINER 
========================= */ 
 
.container { 
    width: 90%; 
    max-width: 1200px; 
    margin: 35px auto; 
} 
 
 
/* ========================= 
   WELCOME 
========================= */ 
 
.welcome { 
    background: linear-gradient( 
        135deg, 
        #2563eb, 
        #1d4ed8 
    ); 
 
    color: white; 
 
    padding: 38px; 
 
    border-radius: 18px; 
 
    margin-bottom: 30px; 
 
    box-shadow: 
        0 10px 30px 
        rgba(37, 99, 235, 0.20); 
} 
 
.welcome h1 { 
    font-size: 30px; 
    margin-bottom: 10px; 
} 
 
.welcome p { 
    font-size: 16px; 
    color: #dbeafe; 
} 
 
 
/* ========================= 
   CARDS 
========================= */ 
 
.cards { 
    display: grid; 
    grid-template-columns: repeat(4, 1fr); 
    gap: 20px; 
    margin-bottom: 30px; 
} 
 
.card { 
    background: #ffffff; 
 
    padding: 28px 20px; 
 
    border-radius: 16px; 
 
    text-align: center; 
 
    box-shadow: 
        0 5px 18px 
        rgba(15, 23, 42, 0.08); 
 
    transition: 0.3s; 
 
    border: 1px solid #dbeafe; 
} 
 
.card:hover { 
    transform: translateY(-6px); 
 
    box-shadow: 
        0 12px 28px 
        rgba(37, 99, 235, 0.15); 
} 
 
.icon { 
    font-size: 38px; 
    margin-bottom: 14px; 
} 
 
.card h3 { 
    color: #1e3a8a; 
    margin-bottom: 8px; 
    font-size: 19px; 
} 
 
.card p { 
    color: #64748b; 
    font-size: 14px; 
} 
 
 
/* ========================= 
   PROFILE 
========================= */ 
 
.profile { 
    background: #ffffff; 
 
    padding: 30px; 
 
    border-radius: 16px; 
 
    box-shadow: 
        0 5px 18px 
        rgba(15, 23, 42, 0.08); 
 
    margin-bottom: 30px; 
 
    border: 1px solid #dbeafe; 
} 
 
.profile h2 { 
    color: #1e3a8a; 
 
    margin-bottom: 20px; 
 
    font-size: 23px; 
} 
 
.profile-row { 
    padding: 14px 0; 
 
    border-bottom: 1px solid #e2e8f0; 
 
    color: #334155; 
} 
 
.profile-row strong { 
    display: inline-block; 
 
    width: 120px; 
 
    color: #475569; 
} 
 
 
/* ========================= 
   QUICK ACTIONS 
========================= */ 
 
.quick { 
    background: #ffffff; 
 
    padding: 30px; 
 
    border-radius: 16px; 
 
    box-shadow: 
        0 5px 18px 
        rgba(15, 23, 42, 0.08); 
 
    border: 1px solid #dbeafe; 
} 
 
.quick h2 { 
    color: #1e3a8a; 
 
    margin-bottom: 20px; 
 
    font-size: 23px; 
} 
 
.buttons { 
    display: flex; 
 
    gap: 15px; 
 
    flex-wrap: wrap; 
} 
 
.buttons a { 
    text-decoration: none; 
 
    background: #2563eb; 
 
    color: white; 
 
    padding: 12px 22px; 
 
    border-radius: 8px; 
 
    font-weight: 500; 
 
    transition: 0.3s; 
} 
 
.buttons a:hover { 
    background: #1d4ed8; 
 
    transform: translateY(-2px); 
} 
 
 
/* ========================= 
   CONTACT BUTTON 
========================= */ 
 
.contact-btn { 
    background: #0f766e !important; 
} 
 
.contact-btn:hover { 
    background: #115e59 !important; 
} 
 
 
/* ========================= 
   MESSAGE BUTTON 
========================= */ 
 
.message-btn { 
    background: #7c3aed !important; 
} 
 
.message-btn:hover { 
    background: #6d28d9 !important; 
} 
 
 
/* ========================= 
   FOOTER 
========================= */ 
 
footer { 
    margin-top: 50px; 
 
    background: #172554; 
 
    color: white; 
 
    text-align: center; 
 
    padding: 22px; 
} 
 
 
/* ========================= 
   MOBILE 
========================= */ 
 
@media(max-width: 900px) { 
 
    .cards { 
        grid-template-columns: repeat(2, 1fr); 
    } 
 
    .nav-links { 
        gap: 10px; 
    } 
 
    .navbar { 
        padding: 0 25px; 
    } 
 
} 
 
 
@media(max-width: 600px) { 
 
    .navbar { 
        padding: 0 15px; 
    } 
 
    .nav-links { 
        display: none; 
    } 
 
    .cards { 
        grid-template-columns: 1fr; 
    } 
 
    .container { 
        width: 92%; 
    } 
 
    .welcome { 
        padding: 28px; 
    } 
 
    .welcome h1 { 
        font-size: 25px; 
    } 
 
    .buttons { 
        flex-direction: column; 
    } 
 
    .buttons a { 
        text-align: center; 
    } 
 
} 
 
</style> 
 
</head> 
 
 
<body> 
 
 
<!-- ========================= 
     NAVBAR 
========================= --> 
 
<div class="navbar"> 
 
 
    <div class="logo"> 
 
        🐾 Pet<span>World</span> 
 
    </div> 
 
 
    <div class="nav-links"> 
 
 
        <a href="user_dashboard.php"> 
            Dashboard 
        </a> 
 
 
        <a href="pets.php"> 
            Pets 
        </a> 
 
 
        <a href="accessories.php"> 
            Accessories 
        </a> 
 
 
        <a href="cart.php"> 
            Cart 
        </a> 
 
 
        <a href="wishlist.php"> 
            Wishlist 
        </a> 
 
 
        <a href="orders.php"> 
            Orders 
        </a> 
 
 
        <!-- MY MESSAGES --> 
 
        <a href="user_messages.php"> 
            💬 My Messages 
        </a> 
 
 
        <!-- CONTACT --> 
 
        <a href="contact.php"> 
            📩 Contact 
        </a> 
 
 
        <a href="logout.php" class="logout"> 
            Logout 
        </a> 
 
 
    </div> 
 
</div> 
 
 
 
<!-- ========================= 
     MAIN 
========================= --> 
 
<div class="container"> 
 
 
    <!-- WELCOME --> 
 
    <div class="welcome"> 
 
        <h1> 
 
            Welcome, 
 
            <?php 
            echo htmlspecialchars($user_name); 
            ?> 
 
            👋 
 
        </h1> 
 
 
        <p> 
 
            Welcome to your PetWorld dashboard. 
            Explore pets, accessories and manage your orders. 
 
        </p> 
 
    </div> 
 
 
 
    <!-- ========================= 
         CARDS 
    ========================= --> 
 
    <div class="cards"> 
 
 
        <!-- PETS --> 
 
        <div class="card"> 
 
            <div class="icon"> 
                🐶 
            </div> 
 
            <h3> 
                Pets 
            </h3> 
 
            <p> 
                Explore available pets 
            </p> 
 
        </div> 
 
 
 
        <!-- ACCESSORIES --> 
 
        <div class="card"> 
 
            <div class="icon"> 
                🛍️ 
            </div> 
 
            <h3> 
                Accessories 
            </h3> 
 
            <p> 
                Shop pet accessories 
            </p> 
 
        </div> 
 
 
 
        <!-- CART --> 
 
        <div class="card"> 
 
            <div class="icon"> 
                🛒 
            </div> 
 
            <h3> 
                My Cart 
            </h3> 
 
            <p> 
                View your cart items 
            </p> 
 
        </div> 
 
 
 
        <!-- ORDERS --> 
 
        <div class="card"> 
 
            <div class="icon"> 
                📦 
            </div> 
 
            <h3> 
                My Orders 
            </h3> 
 
            <p> 
                Track your orders 
            </p> 
 
        </div> 
 
 
    </div> 
 
 
 
    <!-- ========================= 
         PROFILE 
    ========================= --> 
 
    <div class="profile"> 
 
 
        <h2> 
            👤 My Profile 
        </h2> 
 
 
 
        <div class="profile-row"> 
 
            <strong> 
                Name: 
            </strong> 
 
            <?php 
 
            echo htmlspecialchars( 
                $user_name 
            ); 
 
            ?> 
 
        </div> 
 
 
 
        <div class="profile-row"> 
 
            <strong> 
                Email: 
            </strong> 
 
            <?php 
 
            echo htmlspecialchars( 
                $user_email 
            ); 
 
            ?> 
 
        </div> 
 
 
    </div> 
 
 
 
    <!-- ========================= 
         QUICK ACTIONS 
    ========================= --> 
 
    <div class="quick"> 
 
 
        <h2> 
            Quick Actions 
        </h2> 
 
 
        <div class="buttons"> 
 
 
            <a href="pets.php"> 
 
                🐶 Browse Pets 
 
            </a> 
 
 
 
            <a href="accessories.php"> 
 
                🛍️ Shop Accessories 
 
            </a> 
 
 
 
            <a href="cart.php"> 
 
                🛒 View Cart 
 
            </a> 
 
 
 
            <a href="wishlist.php"> 
 
                ❤️ Wishlist 
 
            </a> 
 
 
 
            <a href="orders.php"> 
 
                📦 My Orders 
 
            </a> 
 
 
 
            <!-- SEND MESSAGE --> 
 
            <a 
                href="contact.php" 
                class="contact-btn" 
            > 
 
                📩 Send Message 
 
            </a> 


            <!-- VIEW ADMIN REPLY -->

            <a
                href="user_messages.php"
                class="message-btn"
            >

                💬 My Messages

            </a>
             
 
 
        </div> 
 
 
    </div> 
 
 
</div> 
 
 
 
<!-- ========================= 
     FOOTER 
========================= --> 
 
<footer> 
 
    © 2026 PetWorld | 
    Online Pet Sales & Accessories 
 
</footer> 
 
 
</body> 
 
</html>
```
