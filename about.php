```php
<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>

    <title>About Us - Pet Shop</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        /* ================= HEADER ================= */

        .header {

            background: #222;

            color: white;

            padding: 20px 40px;

            display: flex;

            justify-content: space-between;

            align-items: center;
        }

        .header h1 {
            margin: 0;
        }

        .back-btn {

            background: #3498db;

            color: white;

            text-decoration: none;

            padding: 10px 18px;

            border-radius: 6px;
        }

        /* ================= CONTAINER ================= */

        .container {

            width: 90%;

            max-width: 1000px;

            margin: 40px auto;
        }

        .title {

            text-align: center;

            font-size: 32px;

            font-weight: bold;

            margin-bottom: 30px;
        }

        /* ================= ABOUT ================= */

        .about-box {

            background: white;

            padding: 35px;

            border-radius: 15px;

            box-shadow: 0 3px 15px #ddd;

            text-align: center;
        }

        .pet-icon {

            font-size: 70px;

            margin-bottom: 10px;
        }

        .about-box h2 {

            color: green;

            margin-bottom: 15px;
        }

        .about-box p {

            color: #555;

            line-height: 1.7;

            font-size: 16px;
        }

        /* ================= FEATURES ================= */

        .features {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

            margin-top: 30px;
        }

        .feature {

            background: white;

            padding: 25px;

            text-align: center;

            border-radius: 12px;

            box-shadow: 0 3px 10px #ddd;
        }

        .feature-icon {

            font-size: 45px;

        }

        .feature h3 {

            margin: 12px 0;

        }

        .feature p {

            color: #666;

        }

        /* ================= MISSION ================= */

        .mission {

            background: white;

            padding: 30px;

            margin-top: 30px;

            border-radius: 12px;

            box-shadow: 0 3px 10px #ddd;

        }

        .mission h2 {

            color: green;

        }

        .mission p {

            color: #555;

            line-height: 1.7;

        }

        /* ================= MOBILE ================= */

        @media(max-width:700px) {

            .features {

                grid-template-columns: 1fr;

            }

            .container {

                width: 95%;
            }

        }

    </style>

</head>


<body>


<!-- ================= HEADER ================= -->

<div class="header">

    <h1>

        🐾 Pet Sales & Accessories

    </h1>


    <a
        href="dashboard.php"
        class="back-btn"
    >

        🏠 Dashboard

    </a>

</div>


<!-- ================= MAIN ================= -->

<div class="container">


    <div class="title">

        About Us

    </div>


    <!-- ABOUT BOX -->

    <div class="about-box">


        <div class="pet-icon">

            🐶🐱🐰

        </div>


        <h2>

            Welcome to Our Pet Shop

        </h2>


        <p>

            Our Pet Sales & Accessories Platform
            is designed to make pet shopping simple,
            convenient and user-friendly.

        </p>


        <p>

            Customers can explore different pets,
            find useful pet accessories, add products
            to their shopping cart and place orders
            through our online platform.

        </p>


        <p>

            We aim to provide a simple and enjoyable
            shopping experience for every pet lover.

        </p>


    </div>


    <!-- FEATURES -->

    <div class="features">


        <div class="feature">

            <div class="feature-icon">

                🐶

            </div>

            <h3>

                Pet Collection

            </h3>

            <p>

                Browse different pets available
                on our platform.

            </p>

        </div>


        <div class="feature">

            <div class="feature-icon">

                🦴

            </div>

            <h3>

                Pet Accessories

            </h3>

            <p>

                Find useful accessories and
                products for your pets.

            </p>

        </div>


        <div class="feature">

            <div class="feature-icon">

                🛒

            </div>

            <h3>

                Easy Shopping

            </h3>

            <p>

                Add your favourite products
                to the cart and order easily.

            </p>

        </div>


    </div>


    <!-- MISSION -->

    <div class="mission">


        <h2>

            Our Mission

        </h2>


        <p>

            Our mission is to create an easy-to-use
            online platform where pet lovers can
            discover pets and accessories in one place.

            The platform provides features such as
            product browsing, shopping cart,
            payment, order management and customer
            profile management.

        </p>


    </div>


</div>


</body>

</html>
```
