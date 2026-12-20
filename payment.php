<?php
session_start();
include("config.php");

/* =========================
   LOGIN CHECK
========================= */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* =========================
   CART CHECK
========================= */

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

/* =========================
   CALCULATE TOTAL
========================= */

$total = 0;

foreach ($_SESSION['cart'] as $item) {

    $price = (float)($item['price'] ?? 0);
    $quantity = (int)($item['quantity'] ?? 1);

    $total += $price * $quantity;
}

/* =========================
   CUSTOMER DETAILS
========================= */

$name = $_POST['name'] ?? $_SESSION['user_name'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

/* =========================
   CONFIRM ORDER
========================= */

if (isset($_POST['confirm_order'])) {

    $payment_method = $_POST['payment_method'] ?? '';

    if ($name == '' || $phone == '' || $address == '') {

        $error = "Please fill all delivery details.";

    } elseif ($payment_method == '') {

        $error = "Please select a payment method.";

    } else {

        /* =========================
           CREATE ORDER ID
        ========================= */

        $order_id = "PET" . rand(10000, 99999);

        /* =========================
           SAVE ORDER TO DATABASE
        ========================= */

        $user_id = $_SESSION['user_id'];

        $name_db = mysqli_real_escape_string($conn, $name);
        $phone_db = mysqli_real_escape_string($conn, $phone);
        $address_db = mysqli_real_escape_string($conn, $address);
        $payment_db = mysqli_real_escape_string($conn, $payment_method);

        $order_sql = "INSERT INTO orders
        (
            user_id,
            order_id,
            customer_name,
            phone,
            address,
            total_amount,
            payment_method,
            order_date,
            status
        )
        VALUES
        (
            '$user_id',
            '$order_id',
            '$name_db',
            '$phone_db',
            '$address_db',
            '$total',
            '$payment_db',
            NOW(),
            'Pending'
        )";

        /* =========================
           CHECK DATABASE INSERT
        ========================= */

        if (!mysqli_query($conn, $order_sql)) {

            die("Order Save Error: " . mysqli_error($conn));

        }

        /* =========================
           SAVE ORDER DETAILS IN SESSION
        ========================= */

        $_SESSION['order_id'] = $order_id;
        $_SESSION['customer_name'] = $name;
        $_SESSION['customer_phone'] = $phone;
        $_SESSION['customer_address'] = $address;
        $_SESSION['order_total'] = $total;
        $_SESSION['payment_method'] = $payment_method;

        /* =========================
           SAVE ORDER IN SESSION LIST
        ========================= */

        if (!isset($_SESSION['orders'])) {
            $_SESSION['orders'] = [];
        }

        $_SESSION['orders'][] = [
            'order_id' => $order_id,
            'customer_name' => $name,
            'phone' => $phone,
            'address' => $address,
            'total_amount' => $total,
            'payment_method' => $payment_method,
            'status' => 'Pending',
            'order_date' => date('Y-m-d H:i:s')
        ];

        /* =========================
           CLEAR CART
        ========================= */

        unset($_SESSION['cart']);

        /* =========================
           GO TO SUCCESS PAGE
        ========================= */

        header("Location: order_success.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Payment - Pet Shop</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eef3f8;
    color: #172554;
}

.header {
    background: #172554;
    color: white;
    padding: 18px;
    text-align: center;
}

.header h1 {
    margin: 0;
    font-size: 25px;
}

.container {
    width: 95%;
    max-width: 700px;
    margin: 35px auto;
}

.payment-card {
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.10);
}

.title {
    text-align: center;
    margin-bottom: 30px;
}

.title h2 {
    margin: 0;
    font-size: 28px;
}

.title p {
    color: #64748b;
    margin-top: 8px;
}

.section-title {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 18px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 7px;
    color: #334155;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    font-size: 15px;
    outline: none;
    background: white;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.10);
}

.form-group textarea {
    height: 90px;
    resize: vertical;
}

.total-box {
    margin: 25px 0;
    padding: 20px;
    border-radius: 12px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    text-align: center;
}

.total-text {
    color: #64748b;
    font-size: 14px;
}

.total-price {
    color: #1d4ed8;
    font-size: 30px;
    font-weight: bold;
    margin-top: 5px;
}

.payment-title {
    font-size: 18px;
    font-weight: bold;
    margin: 25px 0 15px;
}

.payment-option {
    margin-bottom: 12px;
}

.payment-option input {
    display: none;
}

.payment-label {
    display: flex;
    align-items: center;
    padding: 15px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.2s;
    background: white;
}

.payment-label:hover {
    border-color: #2563eb;
}

.payment-option input:checked + .payment-label {
    border-color: #2563eb;
    background: #eff6ff;
}

.payment-icon {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    margin-right: 14px;
}

.payment-info {
    flex: 1;
}

.payment-info strong {
    display: block;
    font-size: 16px;
}

.payment-info span {
    display: block;
    color: #64748b;
    font-size: 13px;
    margin-top: 4px;
}

.upi-box {
    display: none;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    padding: 22px;
    border-radius: 12px;
    margin-top: 15px;
    text-align: center;
}

.upi-box h3 {
    margin-top: 0;
    color: #172554;
}

.upi-text {
    color: #64748b;
    font-size: 14px;
}

.qr-box {
    width: 170px;
    height: 170px;
    margin: 18px auto;
    background: white;
    border: 2px solid #172554;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.qr-placeholder {
    text-align: center;
    font-weight: bold;
    color: #172554;
    font-size: 14px;
}

.qr-placeholder span {
    display: block;
    font-size: 45px;
    margin-bottom: 8px;
}

.scan-text {
    font-size: 13px;
    color: #64748b;
}

.upi-id {
    background: white;
    border: 1px solid #dbe3ec;
    padding: 13px;
    border-radius: 8px;
    margin-top: 15px;
    color: #172554;
}

.card-box {
    display: none;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    padding: 22px;
    border-radius: 12px;
    margin-top: 15px;
}

.card-title {
    font-weight: bold;
    margin-bottom: 18px;
    color: #172554;
}

.card-row {
    display: flex;
    gap: 12px;
}

.card-row .form-group {
    flex: 1;
}

.error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.confirm-btn {
    width: 100%;
    padding: 15px;
    margin-top: 22px;
    border: none;
    border-radius: 10px;
    background: #2563eb;
    color: white;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
}

.confirm-btn:hover {
    background: #1d4ed8;
}

.safe {
    text-align: center;
    color: #64748b;
    font-size: 13px;
    margin-top: 18px;
}

@media(max-width:600px) {

    .payment-card {
        padding: 22px;
    }

    .card-row {
        flex-direction: column;
        gap: 0;
    }

}

</style>

</head>

<body>

<div class="header">

    <h1>🐾 Pet Shop</h1>

</div>

<div class="container">

<div class="payment-card">

<div class="title">

    <h2>💳 Payment & Order</h2>

    <p>Complete your order securely</p>

</div>

<?php if (isset($error)) { ?>

<div class="error">

    <?php echo htmlspecialchars($error); ?>

</div>

<?php } ?>

<form method="POST">

<div class="section-title">

    📦 Delivery Details

</div>

<div class="form-group">

<label>Customer Name</label>

<input
    type="text"
    name="name"
    placeholder="Enter your full name"
    value="<?php echo htmlspecialchars($name); ?>"
    required
>

</div>

<div class="form-group">

<label>Phone Number</label>

<input
    type="tel"
    name="phone"
    placeholder="Enter 10 digit phone number"
    value="<?php echo htmlspecialchars($phone); ?>"
    maxlength="10"
    required
>

</div>

<div class="form-group">

<label>Delivery Address</label>

<textarea
    name="address"
    placeholder="Enter your complete delivery address"
    required
><?php echo htmlspecialchars($address); ?></textarea>

</div>

<div class="total-box">

<div class="total-text">

    Total Amount

</div>

<div class="total-price">

    ₹<?php echo number_format($total, 2); ?>

</div>

</div>

<div class="payment-title">

    💰 Select Payment Method

</div>

<div class="payment-option">

<input
    type="radio"
    id="upi"
    name="payment_method"
    value="UPI"
    onclick="showUPI()"
    required
>

<label for="upi" class="payment-label">

<div class="payment-icon">

    📱

</div>

<div class="payment-info">

<strong>UPI Payment</strong>

<span>Google Pay • PhonePe • Paytm</span>

</div>

</label>

</div>

<div class="upi-box" id="upiBox">

<h3>📱 UPI Payment</h3>

<p class="upi-text">

    Pay using your UPI application

</p>

<div class="qr-box">

<div class="qr-placeholder">

<span>▦</span>

QR CODE

</div>

</div>

<p class="scan-text">

    Scan the QR Code using Google Pay, PhonePe or Paytm

</p>

<div class="upi-id">

<strong>UPI ID</strong>

<br>

petshop@upi

</div>

</div>

<div class="payment-option">

<input
    type="radio"
    id="card"
    name="payment_method"
    value="Credit / Debit Card"
    onclick="showCard()"
>

<label for="card" class="payment-label">

<div class="payment-icon">

    💳

</div>

<div class="payment-info">

<strong>Credit / Debit Card</strong>

<span>Visa • Mastercard • RuPay</span>

</div>

</label>

</div>

<div class="card-box" id="cardBox">

<div class="card-title">

    💳 Enter Card Details

</div>

<div class="form-group">

<label>Card Number</label>

<input
    type="text"
    name="card_number"
    placeholder="1234 5678 9012 3456"
    maxlength="19"
>

</div>

<div class="card-row">

<div class="form-group">

<label>Expiry Date</label>

<input
    type="text"
    name="expiry"
    placeholder="MM/YY"
    maxlength="5"
>

</div>

<div class="form-group">

<label>CVV</label>

<input
    type="password"
    name="cvv"
    placeholder="CVV"
    maxlength="3"
>

</div>

</div>

</div>

<div class="payment-option">

<input
    type="radio"
    id="cod"
    name="payment_method"
    value="Cash on Delivery"
    onclick="hidePaymentDetails()"
>

<label for="cod" class="payment-label">

<div class="payment-icon">

    💵

</div>

<div class="payment-info">

<strong>Cash on Delivery</strong>

<span>Pay when your order arrives</span>

</div>

</label>

</div>

<button
    type="submit"
    name="confirm_order"
    class="confirm-btn"
>

    Confirm Order ₹<?php echo number_format($total, 2); ?>

</button>

</form>

<div class="safe">

    🔒 Secure & Safe Order

</div>

</div>

</div>

<script>

function showUPI() {

    document.getElementById("upiBox").style.display = "block";
    document.getElementById("cardBox").style.display = "none";

}

function showCard() {

    document.getElementById("cardBox").style.display = "block";
    document.getElementById("upiBox").style.display = "none";

}

function hidePaymentDetails() {

    document.getElementById("upiBox").style.display = "none";
    document.getElementById("cardBox").style.display = "none";

}

</script>

</body>

</html>