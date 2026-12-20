<?php
session_start();

$order_id = $_SESSION['order_id'] ?? 'PET00000';
$name = $_SESSION['customer_name'] ?? 'Customer';
$total = $_SESSION['order_total'] ?? 0;
$payment_method = $_SESSION['payment_method'] ?? 'Not Selected';
?>

<!DOCTYPE html>
<html>

<head>

<title>Order Successful</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef4ff;
}

.container {
    width: 90%;
    max-width: 550px;
    margin: 70px auto;
}

.success-card {
    background: white;
    padding: 40px;
    text-align: center;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.success-icon {
    width: 80px;
    height: 80px;
    margin: auto;
    border-radius: 50%;
    background: #dcfce7;
    color: #16a34a;
    font-size: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
}

h1 {
    color: #166534;
    margin-top: 25px;
}

.message {
    color: #64748b;
    font-size: 16px;
}

.order-box {
    margin-top: 25px;
    background: #f8fafc;
    padding: 20px;
    border-radius: 12px;
    text-align: left;
}

.row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #e2e8f0;
}

.row:last-child {
    border-bottom: none;
}

.label {
    color: #64748b;
}

.value {
    font-weight: bold;
    color: #172554;
}

.amount {
    color: #2563eb;
    font-size: 20px;
}

.btn {
    display: block;
    margin-top: 25px;
    padding: 14px;
    background: #2563eb;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: bold;
}

.btn:hover {
    background: #1d4ed8;
}

</style>

</head>

<body>

<div class="container">

<div class="success-card">

    <div class="success-icon">
        ✓
    </div>

    <h1>Order Successful!</h1>

    <p class="message">
        Thank you, <?php echo htmlspecialchars($name); ?>.
        Your order has been placed successfully.
    </p>

    <div class="order-box">

        <div class="row">
            <span class="label">Order ID</span>
            <span class="value">
                <?php echo htmlspecialchars($order_id); ?>
            </span>
        </div>

        <div class="row">
            <span class="label">Payment Method</span>
            <span class="value">
                <?php echo htmlspecialchars($payment_method); ?>
            </span>
        </div>

        <div class="row">
            <span class="label">Total Amount</span>
            <span class="value amount">
                ₹<?php echo number_format($total, 2); ?>
            </span>
        </div>

        <div class="row">
            <span class="label">Status</span>
            <span class="value">
                Confirmed
            </span>
        </div>

    </div>

    <a href="user_dashboard.php" class="btn">
        Back to Dashboard
    </a>

</div>

</div>

</body>

</html>