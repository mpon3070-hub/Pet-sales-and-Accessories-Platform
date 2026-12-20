<?php
$conn = new mysqli("localhost", "root", "", "petshop");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$order_id = $_GET['order_id'] ?? '';

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();

$order_result = $stmt->get_result();
$order = $order_result->fetch_assoc();

if (!$order) {
    die("Order not found");
}

$stmt2 = $conn->prepare(
    "SELECT * FROM order_items WHERE order_id = ?"
);
$stmt2->bind_param("i", $order_id);
$stmt2->execute();

$items = $stmt2->get_result();
?>

<!DOCTYPE html>
<html>
<head>

<title>Order Details</title>

<style>
body {
    font-family: Arial;
    background: #fff5f8;
    padding: 30px;
}

.container {
    max-width: 900px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px #ddd;
}

h1 {
    color: #d81b60;
}

.item {
    display: flex;
    align-items: center;
    gap: 20px;
    border-bottom: 1px solid #ddd;
    padding: 15px 0;
}

.item img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 10px;
}

.status {
    background: #ffe4ed;
    padding: 12px;
    border-radius: 8px;
    margin: 15px 0;
    font-weight: bold;
}
</style>

</head>

<body>

<div class="container">

<h1>📦 Order #<?php echo $order['id']; ?></h1>

<p>
<b>Customer:</b>
<?php echo htmlspecialchars($order['customer_name']); ?>
</p>

<p>
<b>Phone:</b>
<?php echo htmlspecialchars($order['phone']); ?>
</p>

<p>
<b>Address:</b>
<?php echo htmlspecialchars($order['address']); ?>
</p>

<div class="status">
Status:
<?php echo htmlspecialchars($order['status']); ?>
</div>

<h2>Ordered Items</h2>

<?php while ($item = $items->fetch_assoc()) { ?>

<div class="item">

    <?php if (!empty($item['image'])) { ?>

        <img src="<?php echo htmlspecialchars($item['image']); ?>">

    <?php } ?>

    <div>

        <h3>
            <?php echo htmlspecialchars($item['item_name']); ?>
        </h3>

        <p>
            Type:
            <?php echo htmlspecialchars($item['item_type']); ?>
        </p>

        <p>
            Price: ₹<?php echo $item['price']; ?>
        </p>

        <p>
            Quantity: <?php echo $item['quantity']; ?>
        </p>

    </div>

</div>

<?php } ?>

<h2>
Total: ₹<?php echo $order['total']; ?>
</h2>

</div>

</body>
</html>