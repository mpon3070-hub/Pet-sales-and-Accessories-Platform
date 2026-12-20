<?php
session_start();

$order_id = "ORD" . rand(10000, 99999);

$total = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $pet) {
        $total += (float)($pet['price'] ?? 0);
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Order Success</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f8;
}

.success-box {

    width: 500px;
    margin: 100px auto;

    background: white;

    padding: 40px;

    text-align: center;

    border-radius: 15px;

    box-shadow: 0 5px 20px #ccc;
}

.success-icon {

    font-size: 70px;
}

h1 {
    color: green;
}

.order-id {

    background: #f1f1f1;

    padding: 15px;

    margin: 20px 0;

    border-radius: 8px;

    font-size: 18px;
}

.amount {

    font-size: 25px;

    color: green;

    font-weight: bold;
}

.btn {

    display: inline-block;

    padding: 12px 25px;

    margin: 10px;

    text-decoration: none;

    color: white;

    border-radius: 6px;
}

.home-btn {
    background: #3498db;
}

.orders-btn {
    background: green;
}

</style>

</head>

<body>

<div class="success-box">

    <div class="success-icon">
        ✅
    </div>

    <h1>
        Order Placed Successfully!
    </h1>

    <p>
        Thank you for your purchase.
    </p>

    <div class="order-id">

        <b>Order ID:</b>

        <?php echo $order_id; ?>

    </div>

    <p>
        Your payment has been successfully processed.
    </p>

    <div class="amount">

        Total Amount:
        ₹<?php echo number_format($total); ?>

    </div>

    <br>

    <a
        href="dashboard.php"
        class="btn home-btn"
    >
        🏠 Dashboard
    </a>

    <a
        href="orders.php"
        class="btn orders-btn"
    >
        📦 My Orders
    </a>

</div>

</body>

</html>