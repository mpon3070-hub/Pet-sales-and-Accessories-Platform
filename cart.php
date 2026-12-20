```php
<?php

session_start();

/* =========================
   CREATE CART
========================= */

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


/* =========================
   REMOVE ITEM
========================= */

if (isset($_GET['remove'])) {

    $index = (int) $_GET['remove'];

    if (
        isset($_SESSION['cart'][$index])
    ) {

        unset($_SESSION['cart'][$index]);

        $_SESSION['cart'] =
            array_values($_SESSION['cart']);
    }

    header("Location: cart.php");

    exit();
}


/* =========================
   CLEAR CART
========================= */

if (isset($_GET['clear'])) {

    $_SESSION['cart'] = [];

    header("Location: cart.php");

    exit();
}


/* =========================
   CART DATA
========================= */

$cart = $_SESSION['cart'];

$total = 0;

foreach ($cart as $item) {

    $total += (float) (
        $item['price'] ?? 0
    );
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>My Cart - Pet Shop</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {

            margin: 0;

            font-family: Arial, sans-serif;

            background: #f4f6f8;
background-image: url("images/pet4.jpg");
            
            
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: #333;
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


        .dashboard-btn {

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


        /* ================= EMPTY CART ================= */

        .empty {

            background: white;

            padding: 60px 20px;

            text-align: center;

            border-radius: 12px;

            box-shadow: 0 3px 10px #ddd;

        }


        .empty-icon {

            font-size: 70px;

        }


        .empty h2 {

            color: #555;

        }


        .shop-btn {

            display: inline-block;

            background: green;

            color: white;

            text-decoration: none;

            padding: 12px 25px;

            border-radius: 6px;

        }


        /* ================= CART CARD ================= */

        .cart-card {

            background: white;

            padding: 25px;

            border-radius: 12px;

            box-shadow: 0 3px 12px #ddd;

        }


        /* ================= ITEM ================= */

        .cart-item {

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 18px;

            border-bottom: 1px solid #eee;

        }


        .cart-item:last-child {

            border-bottom: none;

        }


        .item-left {

            display: flex;

            align-items: center;

            gap: 18px;

        }


        .item-icon {

            width: 70px;

            height: 70px;

            background: #f1f1f1;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 38px;

        }


        .item-name {

            font-size: 18px;

            font-weight: bold;

        }


        .item-type {

            color: #777;

            margin-top: 5px;

        }


        .item-price {

            font-size: 18px;

            font-weight: bold;

            color: green;

        }


        /* ================= REMOVE ================= */

        .remove-btn {

            display: inline-block;

            background: #e74c3c;

            color: white;

            text-decoration: none;

            padding: 8px 13px;

            border-radius: 5px;

            margin-left: 15px;

        }


        .remove-btn:hover {

            background: #c0392b;

        }


        /* ================= TOTAL ================= */

        .summary {

            margin-top: 25px;

            padding: 20px;

            background: #f8f8f8;

            border-radius: 8px;

            text-align: right;

        }


        .summary h2 {

            color: green;

        }


        /* ================= BUTTONS ================= */

        .buttons {

            margin-top: 20px;

            display: flex;

            justify-content: space-between;

            gap: 10px;

        }


        .btn {

            display: inline-block;

            padding: 12px 20px;

            border-radius: 6px;

            color: white;

            text-decoration: none;

            text-align: center;

        }


        .continue {

            background: #3498db;

        }


        .clear {

            background: #e74c3c;

        }


        .payment {

            background: green;

        }


        /* ================= MOBILE ================= */

        @media(max-width:650px) {

            .header {

                flex-direction: column;

                gap: 15px;

            }


            .cart-item {

                flex-direction: column;

                align-items: flex-start;

                gap: 15px;

            }


            .item-left {

                width: 100%;

            }


            .buttons {

                flex-direction: column;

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
        class="dashboard-btn"
    >

        🏠 Dashboard

    </a>

</div>


<!-- ================= MAIN ================= -->

<div class="container">


    <div class="title">

        🛒 My Shopping Cart

    </div>


    <?php if (empty($cart)) { ?>


        <!-- EMPTY CART -->

        <div class="empty">


            <div class="empty-icon">

                🛒

            </div>


            <h2>

                Your Cart is Empty

            </h2>


            <p>

                Add pets or accessories to your cart.

            </p>


            <br>


            <a
                href="pets.php"
                class="shop-btn"
            >

                🐶 Shop Pets

            </a>


            <a
                href="accessories.php"
                class="shop-btn"
            >

                🦴 Accessories

            </a>


        </div>


    <?php } else { ?>


        <!-- CART -->

        <div class="cart-card">


            <?php foreach ($cart as $index => $item) { ?>


                <div class="cart-item">


                    <div class="item-left">


                        <div class="item-icon">

                            <?php

                            if (
                                ($item['type'] ?? '')
                                === 'Accessory'
                            ) {

                                echo "🦴";

                            } else {

                                echo "🐾";

                            }

                            ?>

                        </div>

                        <div>


                            <div class="item-name">

                                <?php

                                echo htmlspecialchars(
                                    $item['name'] ?? 'Product'
                                );

                                ?>

                            </div>


                            <div class="item-type">

                                <?php

                                echo htmlspecialchars(
                                    $item['type'] ?? 'Product'
                                );

                                ?>

                            </div>


                        </div>


                    </div>


                    <div>


                        <span class="item-price">

                            ₹<?php

                            echo number_format(
                                (float)(
                                    $item['price'] ?? 0
                                )
                            );

                            ?>

                        </span>


                        <a
                            href="cart.php?remove=<?php echo $index; ?>"
                            class="remove-btn"
                            onclick="return confirm('Remove this item from cart?');"
                        >

                            ❌ Remove

                        </a>


                    </div>


                </div>


            <?php } ?>


            <!-- ================= SUMMARY ================= -->

            <div class="summary">

                <h2>

                    Total Amount:

                    ₹<?php

                    echo number_format($total);

                    ?>

                </h2>

            </div>


            <!-- ================= BUTTONS ================= -->

            <div class="buttons">


                <a
                    href="pets.php"
                    class="btn continue"
                >

                    ← Continue Shopping

                </a>


                <a
                    href="cart.php?clear=1"
                    class="btn clear"
                    onclick="return confirm('Are you sure you want to clear the cart?');"
                >

                    🗑️ Clear Cart

                </a>


                <a
                    href="payment.php"
                    class="btn payment"
                >

                    💳 Proceed to Payment

                </a>


            </div>


        </div>


    <?php } ?>


</div>


</body>

</html>

