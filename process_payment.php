<?php
session_start();

$conn = new mysqli("localhost", "root", "", "petshop");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* Check Login */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Check POST */
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: checkout.php");
    exit();
}

$order_id = intval($_POST['order_id']);
$payment_method = $_POST['payment_method'];

/* Allowed Payment Methods */
$allowed_methods = [
    "Cash on Delivery",
    "UPI",
    "Card",
    "Net Banking"
];

if (!in_array($payment_method, $allowed_methods)) {
    die("Invalid payment method.");
}


/* Get Order Details */
$sql = "SELECT *
        FROM orders
        WHERE id = ?
        AND user_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Order not found.");
}

$order = $result->fetch_assoc();

$total_amount = $order['total_amount'];


/* Generate Transaction ID */

if ($payment_method == "Cash on Delivery") {

    $transaction_id = "COD-" . $order_id . "-" . time();

    $payment_status = "Pending";

} else {

    $transaction_id = "TXN-" . strtoupper(
        substr(md5(uniqid()), 0, 10)
    );

    /*
       Demo payment system.
       Real payment gateway is not connected.
    */

    $payment_status = "Success";
}


/* Insert Payment */

$payment_sql = "INSERT INTO payments
                (
                    order_id,
                    user_id,
                    amount,
                    payment_method,
                    transaction_id,
                    payment_status
                )
                VALUES (?, ?, ?, ?, ?, ?)";

$payment_stmt = $conn->prepare($payment_sql);

if (!$payment_stmt) {
    die("Payment preparation failed: " . $conn->error);
}

$payment_stmt->bind_param(
    "iidsss",
    $order_id,
    $user_id,
    $total_amount,
    $payment_method,
    $transaction_id,
    $payment_status
);


if ($payment_stmt->execute()) {

    /* Update Order Payment Status */

    if ($payment_status == "Success") {

        $order_status = "Confirmed";
        $order_payment_status = "Paid";

    } else {

        $order_status = "Confirmed";
        $order_payment_status = "Pending";
    }


    $update_sql = "UPDATE orders
                   SET order_status = ?,
                       payment_status = ?
                   WHERE id = ?
                   AND user_id = ?";

    $update_stmt = $conn->prepare($update_sql);

    $update_stmt->bind_param(
        "ssii",
        $order_status,
        $order_payment_status,
        $order_id,
        $user_id
    );

    $update_stmt->execute();


    /* Redirect to Success Page */

    header(
        "Location: payment_success.php?order_id="
        . $order_id
    );

    exit();

} else {

    echo "<script>
            alert('Payment failed!');
            window.location.href='checkout.php';
          </script>";
}


$payment_stmt->close();
$stmt->close();
$conn->close();

?>