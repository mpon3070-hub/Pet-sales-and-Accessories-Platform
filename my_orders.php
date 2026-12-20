<?php
session_start();

$conn = new mysqli("localhost", "root", "", "petshop");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$customer_name = $_SESSION['customer_name'] ?? '';

if ($customer_name == '') {
    echo "<h2>Please login first.</h2>";
    exit;
}

$stmt = $conn->prepare(
    "SELECT * FROM orders
     WHERE customer_name = ?
     ORDER BY id DESC"
);

$stmt->bind_param("s", $customer_name);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders</title>

<style>
body {
    font-family: Arial;
    background: #fff5f8;
    padding: 30px;
}

.container {
    max-width: 900px;
    margin: auto;
}

h1 {
    text-align: center;
    color: #d81b60;
}

.order {
    background: white;
    padding: 20px;
    margin: 20px 0;
    border-radius: 15px;
    box-shadow: 0 5px 15px #ddd;
}

.status {
    display: inline-block;
    padding: 10px 15px;
    background: #ffe4ed;
    border-radius: 8px;
    font-weight: bold;
}

.track {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 18px;
    background: #e91e63;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}
</style>

</head>

<body>

<div class="container">

<h1>📦 My Orders</h1>

<?php if ($result->num_rows > 0) { ?>

    <?php while ($order = $result->fetch_assoc()) { ?>

        <div class="order">

            <h2>
                Order #<?php echo $order['id']; ?>
            </h2>

            <p>
                <b>Total:</b>
                ₹<?php echo $order['total']; ?>
            </p>

            <p>
                <b>Payment:</b>
                <?php echo htmlspecialchars($order['payment_method']); ?>
            </p>

            <p>
                <b>Order Date:</b>
                <?php echo $order['order_date']; ?>
            </p>

            <p class="status">
                <?php echo htmlspecialchars($order['status']); ?>
            </p>

            <br>

            <a class="track"
               href="order_tracking.php?order_id=<?php echo $order['id']; ?>">
                Track Order
            </a>

        </div>

    <?php } ?>

<?php } else { ?>

    <div class="order">
        <h3>No orders found.</h3>
    </div>

<?php } ?>

</div>

</body>
</html>