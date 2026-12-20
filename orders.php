```php
<?php

session_start();

/* =========================
   ORDERS
========================= */

$orders = $_SESSION['orders'] ?? [];

?>

<!DOCTYPE html>
<html>

<head>

    <title>My Orders - Pet Shop</title>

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

        /* ================= EMPTY ================= */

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

        /* ================= ORDER CARD ================= */

        .order-card {

            background: white;

            padding: 25px;

            margin-bottom: 25px;

            border-radius: 12px;

            box-shadow: 0 3px 12px #ddd;

        }

        .order-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            border-bottom: 1px solid #ddd;

            padding-bottom: 15px;

            margin-bottom: 15px;

        }

        .order-id {

            font-size: 18px;

            font-weight: bold;

            color: #3498db;

        }

        .status {

            background: #dff5df;

            color: green;

            padding: 7px 12px;

            border-radius: 20px;

            font-weight: bold;

        }

        .order-info {

            color: #555;

            margin-bottom: 20px;

        }

        /* ================= ITEMS ================= */

        .items-title {

            font-size: 18px;

            font-weight: bold;

            margin-bottom: 10px;

        }

        .item {

            display: flex;

            justify-content: space-between;

            padding: 12px;

            background: #f7f7f7;

            border-radius: 6px;

            margin-bottom: 7px;

        }

        .total {

            text-align: right;

            font-size: 20px;

            font-weight: bold;

            color: green;

            margin-top: 15px;

        }

        /* ================= MOBILE ================= */

        @media(max-width:600px) {

            .header {

                flex-direction: column;

                gap: 15px;

            }

            .order-header {

                flex-direction: column;

                gap: 10px;

                align-items: flex-start;

            }

            .item {

                flex-direction: column;

                gap: 5px;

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

        📦 My Orders

    </div>


    <?php if (empty($orders)) { ?>


        <!-- EMPTY ORDERS -->

        <div class="empty">

            <div class="empty-icon">

                📦

            </div>

            <h2>

                No Orders Found

            </h2>

            <p>

                You haven't placed any orders yet.

            </p>

            <br>

            <a
                href="pets.php"
                class="shop-btn"
            >

                🐶 Start Shopping

            </a>

        </div>


    <?php } else { ?>


        <!-- ================= ORDERS ================= -->

        <?php foreach (array_reverse($orders) as $order) { ?>


            <div class="order-card">


                <div class="order-header">


                    <div class="order-id">

                        Order #<?php

                        echo htmlspecialchars(
                            $order['order_id'] ?? 'N/A'
                        );

                        ?>

                    </div>


                    <div class="status">

                        <?php

                        echo htmlspecialchars(
                            $order['status'] ?? 'Placed'
                        );

                        ?>

                    </div>


                </div>


                <div class="order-info">

                    <strong>

                        Customer:

                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $order['customer_name'] ?? 'Customer'
                    );

                    ?>

                    <br><br>


                    <strong>

                        Date:

                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $order['date'] ?? ''
                    );

                    ?>

                    <br><br>


                    <strong>

                        Payment:

                    </strong>

                    <?php

                    echo htmlspecialchars(
                        $order['payment'] ?? ''
                    );

                    ?>

                </div>


                <div class="items-title">

                    🛍️ Ordered Items

                </div>


                <?php

                $items = $order['items'] ?? [];

                foreach ($items as $item) {

                ?>


                    <div class="item">


                        <span>

                            🐾

                            <?php

                            echo htmlspecialchars(
                                $item['name'] ?? 'Product'
                            );

                            ?>

                        </span>


                        <strong>

                            ₹<?php

                            echo number_format(
                                (float)(
                                    $item['price'] ?? 0
                                )
                            );

                            ?>

                        </strong>


                    </div>


                <?php } ?>


                <div class="total">

                    Total:

                    ₹<?php

                    echo number_format(
                        (float)(
                            $order['total'] ?? 0
                        )
                    );

                    ?>

                </div>


            </div>


        <?php } ?>


    <?php } ?>


</div>


</body>

</html>
```
