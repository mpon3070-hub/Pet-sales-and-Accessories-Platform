```php
<?php

session_start();

/* =========================
   USER DETAILS
========================= */

$name = $_SESSION['name'] ?? "Pet Shop Customer";
$email = $_SESSION['email'] ?? "customer@gmail.com";
$phone = $_SESSION['phone'] ?? "Not Available";
$address = $_SESSION['address'] ?? "Not Available";

?>

<!DOCTYPE html>

<html>

<head>

    <title>My Profile - Pet Shop</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            background-image: url("images/pet3.jpg");
            
            
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: #333;
        }

        /* HEADER */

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

        /* CONTAINER */

        .container {

            width: 90%;

            max-width: 800px;

            margin: 40px auto;
        }

        .title {

            text-align: center;

            font-size: 30px;

            font-weight: bold;

            margin-bottom: 30px;
        }

        /* PROFILE */

        .profile-card {

            background: white;

            padding: 35px;

            border-radius: 15px;

            box-shadow: 0 3px 15px #ddd;
        }

        .profile-top {

            text-align: center;

            margin-bottom: 30px;
        }

        .profile-icon {

            width: 100px;

            height: 100px;

            background: #eaf7ea;

            border-radius: 50%;

            margin: auto;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 55px;
        }

        .profile-top h2 {

            margin: 15px 0 5px;
        }

        .profile-top p {

            color: #777;

        }

        /* DETAILS */

        .detail {

            display: flex;

            justify-content: space-between;

            padding: 15px;

            border-bottom: 1px solid #eee;

        }

        .detail:last-child {

            border-bottom: none;

        }

        .label {

            font-weight: bold;

            color: #555;

        }

        .value {

            color: #222;

        }

        /* BUTTON */

        .buttons {

            text-align: center;

            margin-top: 25px;
        }

        .btn {

            display: inline-block;

            padding: 12px 25px;

            border-radius: 6px;

            color: white;

            text-decoration: none;

            margin: 5px;
        }

        .dashboard {

            background: #3498db;
        }

        .orders {

            background: green;
        }

        @media(max-width:600px) {

            .container {

                width: 95%;
            }

            .detail {

                flex-direction: column;

                gap: 5px;
            }

        }

    </style>

</head>


<body>


<!-- HEADER -->

<div class="header">

    <h1>

        🐾 Pet Shop

    </h1>


    <a
        href="dashboard.php"
        class="back-btn"
    >

        ← Dashboard

    </a>

</div>


<!-- MAIN -->

<div class="container">


    <div class="title">

        👤 My Profile

    </div>


    <div class="profile-card">


        <!-- PROFILE ICON -->

        <div class="profile-top">

            <div class="profile-icon">

                👤

            </div>


            <h2>

                <?php
                echo htmlspecialchars($name);
                ?>

            </h2>


            <p>

                Pet Shop Customer

            </p>

        </div>


        <!-- DETAILS -->

        <div class="detail">

            <span class="label">

                👤 Name

            </span>

            <span class="value">

                <?php
                echo htmlspecialchars($name);
                ?>

            </span>

        </div>


        <div class="detail">

            <span class="label">

                📧 Email

            </span>

            <span class="value">

                <?php
                echo htmlspecialchars($email);
                ?>

            </span>

        </div>


        <div class="detail">

            <span class="label">

                📱 Phone

            </span>

            <span class="value">

                <?php
                echo htmlspecialchars($phone);
                ?>

            </span>

        </div>


        <div class="detail">

            <span class="label">

                🏠 Address

            </span>

            <span class="value">

                <?php
                echo htmlspecialchars($address);
                ?>

            </span>

        </div>


        <!-- BUTTONS -->

        <div class="buttons">

            <a
                href="dashboard.php"
                class="btn dashboard"
            >

                🏠 Dashboard

            </a>


            <a
                href="orders.php"
                class="btn orders"
            >

                📦 My Orders

            </a>

        </div>


    </div>

</div>


</body>

</html>
```
