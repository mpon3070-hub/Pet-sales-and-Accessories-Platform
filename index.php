
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #fffaf5;
    color: #333;
}

/* =========================
   NAVBAR
========================= */

.navbar {
    width: 100%;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: #e67e22;
}

.navbar nav {
    display: flex;
    gap: 25px;
}

.navbar nav a {
    text-decoration: none;
    color: #333;
    font-weight: 600;
}

.navbar nav a:hover,
.navbar nav .active {
    color: #e67e22;
}


/* =========================
   HERO
========================= */

.hero {
    min-height: 560px;
    padding: 60px 8%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff0df;
}

.hero-content {
    width: 50%;
}

.hero-content h1 {
    font-size: 50px;
    line-height: 1.2;
    margin-bottom: 20px;
}

.hero-content h1 span {
    color: #e67e22;
}

.hero-content p {
    font-size: 18px;
    line-height: 1.7;
    margin-bottom: 30px;
    color: #666;
}

.hero-buttons {
    display: flex;
    gap: 15px;
}

.btn {
    display: inline-block;
    padding: 14px 25px;
    background: #e67e22;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
}

.btn:hover {
    background: #cf6415;
}

.btn.secondary {
    background: white;
    color: #e67e22;
    border: 2px solid #e67e22;
}

.hero-image {
    width: 42%;
}

.hero-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 25px;
}


/* =========================
   COMMON SECTION
========================= */

section {
    padding: 70px 8%;
}

.section-title {
    text-align: center;
    margin-bottom: 40px;
}

.section-title h2 {
    font-size: 34px;
    margin-bottom: 12px;
}

.section-title p {
    color: #777;
    font-size: 16px;
}


/* =========================
   FEATURES
========================= */

.features {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.feature-card {
    background: white;
    padding: 30px 20px;
    text-align: center;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.feature-icon {
    font-size: 42px;
    margin-bottom: 15px;
}

.feature-card h3 {
    margin-bottom: 12px;
}

.feature-card p {
    color: #777;
    line-height: 1.6;
}


/* =========================
   PET CARDS
========================= */

.pets-section {
    background: #f9f9f9;
}

.pet-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.pet-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.pet-card:hover {
    transform: translateY(-8px);
}

.pet-image {
    position: relative;
}

.pet-image img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}

.pet-status {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #27ae60;
    color: white;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 13px;
}

.pet-details {
    padding: 22px;
}

.pet-details h3 {
    font-size: 22px;
    margin-bottom: 15px;
}

.pet-details p {
    margin: 8px 0;
    color: #666;
}

.price {
    font-size: 22px;
    font-weight: bold;
    color: #e67e22 !important;
    margin-top: 15px !important;
}

.pet-buttons {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 18px;
}

.view-btn {
    flex: 1;
    text-align: center;
    padding: 11px;
    background: #e67e22;
    color: white;
    text-decoration: none;
    border-radius: 7px;
    font-weight: bold;
}

.heart-btn {
    width: 45px;
    height: 42px;
    display: flex;
    justify-content: center;
    align-items: center;
    border: 1px solid #ddd;
    border-radius: 7px;
    text-decoration: none;
    color: #e74c3c;
    font-size: 24px;
}

.view-all {
    text-align: center;
    margin-top: 40px;
}

.all-btn {
    display: inline-block;
    padding: 13px 25px;
    background: #333;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}


/* =========================
   PET INFORMATION
========================= */

.pet-info {
    background: #fff0df;
}

.info-content {
    max-width: 750px;
}

.info-content h2 {
    font-size: 35px;
    margin-bottom: 20px;
}

.info-content p {
    color: #666;
    line-height: 1.8;
    margin-bottom: 15px;
}


/* =========================
   FOOTER
========================= */

footer {
    background: #222;
    color: white;
    padding-top: 50px;
}

.footer-content {
    padding: 0 8% 40px;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 50px;
}

.footer-content h3 {
    margin-bottom: 18px;
}

.footer-content p {
    color: #bbb;
    line-height: 1.7;
}

.footer-content a {
    display: block;
    color: #bbb;
    text-decoration: none;
    margin: 10px 0;
}

.footer-content a:hover {
    color: #e67e22;
}

.copyright {
    border-top: 1px solid #444;
    text-align: center;
    padding: 20px;
    color: #aaa;
}


/* =========================
   MOBILE
========================= */

@media (max-width: 900px) {

    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .navbar nav {
        flex-wrap: wrap;
        justify-content: center;
    }

    .hero {
        flex-direction: column;
        gap: 40px;
    }

    .hero-content,
    .hero-image {
        width: 100%;
    }

    .hero-content h1 {
        font-size: 38px;
    }

    .features {
        grid-template-columns: repeat(2, 1fr);
    }

    .pet-container {
        grid-template-columns: 1fr;
    }

    .footer-content {
        grid-template-columns: 1fr;
    }
}

</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetCare - Pet Sales & Accessories</title>

    
</head>

<body>

<!-- =========================
     NAVIGATION BAR
========================= -->

<header class="navbar">

    <div class="logo">
        🐾 PetCare
    </div>

    <nav>
        <a href="index.php" class="active">Home</a>
        <a href="pets.php">Pets</a>
        <a href="accessories.php">Accessories</a>
        <a href="cart.php">Cart 🛒</a>
        <a href="wishlist.php">Wishlist ♡</a>
        <a href="register.php">register</a>
        <a href="login.php">Login</a>
    </nav>

</header>


<!-- =========================
     HERO SECTION
========================= -->

<section class="hero">

    <div class="hero-content">

        <h1>
            Find Your Perfect
            <span>Pet Companion</span>
        </h1>

        <p>
            Discover adorable pets and quality accessories
            for your lovely companions.
        </p>

        <div class="hero-buttons">

            <a href="pets.php" class="btn">
                Explore Pets
            </a>

            <a href="accessories.php" class="btn secondary">
                Shop Accessories
            </a>

        </div>

    </div>

    <div class="hero-image">

        <img src="images/nobita.jpg"
             alt="Cute Pet">

    </div>

</section>


<!-- =========================
     ABOUT PET SECTION
========================= -->

<section class="about">

    <div class="section-title">

        <h2>Why Choose Our Pet Platform?</h2>

        <p>
            We help you find pets and pet accessories
            in one convenient platform.
        </p>

    </div>


    <div class="features">

        <div class="feature-card">

            <div class="feature-icon">🐶</div>

            <h3>Healthy Pets</h3>

            <p>
                Find healthy and lovable pets
                with complete information.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">🛍️</div>

            <h3>Pet Accessories</h3>

            <p>
                Shop food, toys, collars and
                other useful pet products.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">🚚</div>

            <h3>Easy Ordering</h3>

            <p>
                Add your favourite products to
                cart and place your order easily.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">❤️</div>

            <h3>Wishlist</h3>

            <p>
                Save your favourite pets and
                accessories for later.
            </p>

        </div>

    </div>

</section>


<!-- =========================
     FEATURED PETS
========================= -->

<section class="pets-section">

    <div class="section-title">

        <h2>Featured Pets</h2>

        <p>
            Meet some of our lovely pets.
        </p>

    </div>


    <div class="pet-container">


        <!-- PET 1 -->

        <div class="pet-card">

            <div class="pet-image">

                <img src="images/sai.jpg"
                     alt="Golden Retriever">

                <span class="pet-status">
                    Available
                </span>

            </div>


            <div class="pet-details">

                <h3>Golden Retriever</h3>

                <p>
                    <strong>Breed:</strong>
                    Golden Retriever
                </p>

                <p>
                    <strong>Age:</strong>
                    2 Years
                </p>

                <p class="price">
                    ₹25,000
                </p>


                <div class="pet-buttons">

                    <a href="pets.php"
                       class="view-btn">
                        View Details
                    </a>

                    <a href="wishlist.php"
                       class="heart-btn">
                        ♡
                    </a>

                </div>

            </div>

        </div>


        <!-- PET 2 -->

        <div class="pet-card">

            <div class="pet-image">

                <img src="images/cat 1.jpg"
                     alt="Persian Cat">

                <span class="pet-status">
                    Available
                </span>

            </div>


            <div class="pet-details">

                <h3>Persian Cat</h3>

                <p>
                    <strong>Breed:</strong>
                    Persian
                </p>

                <p>
                    <strong>Age:</strong>
                    1 Year
                </p>

                <p class="price">
                    ₹18,000
                </p>


                <div class="pet-buttons">

                    <a href="pets.php"
                       class="view-btn">
                        View Details
                    </a>

                    <a href="wishlist.php"
                       class="heart-btn">
                        ♡
                    </a>

                </div>

            </div>

        </div>


        <!-- PET 3 -->

        <div class="pet-card">

            <div class="pet-image">

                <img src="images/bruno.jpg"
                     alt="Labrador Puppy">

                <span class="pet-status">
                    Available
                </span>

            </div>


            <div class="pet-details">

                <h3>Labrador Puppy</h3>

                <p>
                    <strong>Breed:</strong>
                    Labrador
                </p>

                <p>
                    <strong>Age:</strong>
                    6 Months
                </p>

                <p class="price">
                    ₹20,000
                </p>


                <div class="pet-buttons">

                    <a href="pets.php"
                       class="view-btn">
                        View Details
                    </a>

                    <a href="wishlist.php"
                       class="heart-btn">
                        ♡
                    </a>

                </div>

            </div>

        </div>


    </div>


    <div class="view-all">

        <a href="pets.php" class="all-btn">
            View All Pets →
        </a>

    </div>

</section>


<!-- =========================
     PET INFORMATION
========================= -->

<section class="pet-info">

    <div class="info-content">

        <h2>
            Everything You Need
            For Your Lovely Pet
        </h2>

        <p>
            Our platform provides pets and accessories
            with important information such as breed,
            age, price and description.
        </p>

        <p>
            You can easily browse pets, compare products,
            add items to your wishlist and cart,
            and place your order online.
        </p>

        <a href="pets.php" class="btn">
            Explore Now
        </a>

    </div>

</section>


<!-- =========================
     FOOTER
========================= -->

<footer>

    <div class="footer-content">

        <div>
            <h3>🐾 PetCare</h3>

            <p>
                Your trusted platform for
                pets and pet accessories.
            </p>
        </div>


        <div>
            <h3>Quick Links</h3>

            <a href="index.php">Home</a>
            <a href="pets.php">Pets</a>
            <a href="accessories.php">Accessories</a>
            <a href="contact.php">Contact</a>
        </div>


        <div>
            <h3>Contact</h3>

            <p>📞 +91 98765 43210</p>
            <p>✉️ petcare@gmail.com</p>
        </div>

    </div>


    <div class="copyright">

        <p>
            © 2026 PetCare - Pet Sales & Accessories Platform
        </p>

    </div>

</footer>

</body>

</html>

