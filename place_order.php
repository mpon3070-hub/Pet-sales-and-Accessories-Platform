<?php

session_start();

$order_id = $_SESSION['order_id'] ?? 'PET00000';
$name = $_SESSION['customer_name'] ?? '';
$total = $_SESSION['order_total'] ?? 0;

?>

<!DOCTYPE html>
<html>

<head>

<title>Order Successful</title>

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f8ff;
    text-align: center;
}

.success-box {
    width: 500px;
    max-width: 85%;
    margin: 100px auto;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 20px #ddd;
}

.check {
    font-size: 70px;
    color: green;
}

h1 {
    color: green;
}

.order-id {
    font-size: 20px;
    font-weight: bold;
    margin: 20px;
}

.total {
    font-size: 18px;
    margin: 15px;
}

a {
    display: inline-block;
    padding: 12px 25px;
    background: #2563eb;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    margin: 5px;
}

</style>

</head>

<body>

<div class="success-box">

<div class="check">✓</div>

<h1>Order Successful!</h1>

<p>Thank you, <?php echo htmlspecialchars($name); ?>!</p>

<p>Your order has been placed successfully.</p>

<div class="order-id">
    Order ID: <?php echo htmlspecialchars($order_id); ?>
</div>

<div class="total">
    Total Amount: ₹<?php echo number_format($total, 2); ?>
</div>

<a href="user_dashboard.php">Go to Dashboard</a>

<a href="pets.php">Continue Shopping</a>

</div>

</body>

</html>