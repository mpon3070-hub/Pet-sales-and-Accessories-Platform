<?php

session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include("config.php");


/* =========================
   COUNTS
========================= */

$pet_count = 0;
$accessory_count = 0;
$order_count = 0;
$user_count = 0;


/* Pets Count */

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pets");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $pet_count = $row['total'];
}


/* Accessories Count */

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM accessories");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $accessory_count = $row['total'];
}


/* Users Count */

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $user_count = $row['total'];
}


/* Orders Count */

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $order_count = $row['total'];
}


/* =========================
   RECENT ORDERS
========================= */

$orders = false;

$order_sql = "
    SELECT
        id,
        customer_name,
        phone,
        total_amount,
        payment_method,
        status,
        order_date
    FROM orders
    ORDER BY id DESC
    LIMIT 10
";

$order_result = mysqli_query($conn, $order_sql);

if ($order_result) {
    $orders = $order_result;
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard - Pet Shop</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* =========================
   RESET
========================= */

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #172554;
}


/* =========================
   SIDEBAR
========================= */

.sidebar {

    position: fixed;

    left: 0;
    top: 0;

    width: 250px;
    height: 100vh;

    background: #172554;

    color: white;

    padding: 25px 18px;
}


.logo {

    text-align: center;

    font-size: 24px;

    font-weight: bold;

    margin-bottom: 35px;
}


.admin-name {

    background: #1e3a8a;

    padding: 15px;

    border-radius: 12px;

    text-align: center;

    margin-bottom: 25px;
}


.menu a {

    display: block;

    color: #dbeafe;

    text-decoration: none;

    padding: 14px 16px;

    border-radius: 9px;

    margin-bottom: 7px;

    font-size: 15px;
}


.menu a:hover {

    background: #2563eb;

    color: white;
}


.menu .active {

    background: #2563eb;

    color: white;
}


.logout {

    position: absolute;

    bottom: 25px;

    left: 18px;

    right: 18px;
}

.logout a {

    display: block;

    text-align: center;

    padding: 12px;

    background: #dc2626;

    color: white;

    text-decoration: none;

    border-radius: 9px;

    font-weight: bold;
}


/* =========================
   MAIN
========================= */

.main {

    margin-left: 250px;

    padding: 30px;
}


/* =========================
   TOP BAR
========================= */

.topbar {

    display: flex;

    justify-content: space-between;

    align-items: center;

    background: white;

    padding: 20px 25px;

    border-radius: 15px;

    margin-bottom: 25px;

    box-shadow: 0 3px 15px rgba(0,0,0,0.06);
}


.topbar h1 {

    margin: 0;

    font-size: 25px;
}


.topbar p {

    margin: 5px 0 0;

    color: #64748b;
}


/* =========================
   CARDS
========================= */

.cards {

    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 18px;

    margin-bottom: 30px;
}


.card {

    background: white;

    padding: 22px;

    border-radius: 15px;

    box-shadow: 0 3px 15px rgba(0,0,0,0.06);

    transition: 0.2s;
}


.card:hover {

    transform: translateY(-3px);
}


.card-top {

    display: flex;

    justify-content: space-between;

    align-items: center;
}


.card-icon {

    width: 48px;

    height: 48px;

    border-radius: 12px;

    background: #eff6ff;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 23px;
}


.card h2 {

    margin: 18px 0 5px;

    font-size: 30px;
}


.card p {

    margin: 0;

    color: #64748b;
}


/* =========================
   SECTION
========================= */

.section {

    background: white;

    border-radius: 15px;

    padding: 25px;

    box-shadow: 0 3px 15px rgba(0,0,0,0.06);

    margin-bottom: 25px;
}


.section-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 20px;
}


.section-header h2 {

    margin: 0;

    font-size: 21px;
}


.view-btn {

    background: #2563eb;

    color: white;

    text-decoration: none;

    padding: 9px 15px;

    border-radius: 8px;

    font-size: 14px;
}


/* =========================
   TABLE
========================= */

.table-container {

    width: 100%;

    overflow-x: auto;
}


table {

    width: 100%;

    border-collapse: collapse;

    min-width: 750px;
}


th {

    background: #eff6ff;

    color: #172554;

    padding: 14px;

    text-align: left;

    font-size: 14px;
}


td {

    padding: 14px;

    border-bottom: 1px solid #e2e8f0;

    color: #475569;

    font-size: 14px;
}


tr:hover {

    background: #f8fafc;
}


/* =========================
   STATUS
========================= */

.status {

    display: inline-block;

    padding: 6px 11px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: bold;
}


.status-pending {

    background: #fef3c7;

    color: #92400e;
}


.status-confirmed {

    background: #dcfce7;

    color: #166534;
}


.status-completed {

    background: #dbeafe;

    color: #1e40af;
}


.status-cancelled {

    background: #fee2e2;

    color: #991b1b;
}


/* =========================
   EMPTY
========================= */

.empty {

    text-align: center;

    padding: 40px;

    color: #64748b;
}


.empty-icon {

    font-size: 45px;

    margin-bottom: 10px;
}


/* =========================
   QUICK ACTIONS
========================= */

.quick-actions {

    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 15px;
}


.quick {

    padding: 20px;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

    text-decoration: none;

    color: #172554;

    transition: 0.2s;
}


.quick:hover {

    border-color: #2563eb;

    background: #eff6ff;
}


.quick-icon {

    font-size: 28px;

    margin-bottom: 10px;
}


.quick strong {

    display: block;

    margin-bottom: 5px;
}


.quick span {

    color: #64748b;

    font-size: 13px;
}


/* =========================
   MOBILE
========================= */

@media(max-width:1000px) {

    .cards {

        grid-template-columns: repeat(2, 1fr);
    }

    .quick-actions {

        grid-template-columns: 1fr 1fr;
    }
}


@media(max-width:700px) {

    .sidebar {

        width: 100%;

        height: auto;

        position: relative;
    }

    .logout {

        position: relative;

        left: auto;

        right: auto;

        bottom: auto;

        margin-top: 20px;
    }

    .main {

        margin-left: 0;

        padding: 15px;
    }

    .cards {

        grid-template-columns: 1fr;
    }

    .quick-actions {

        grid-template-columns: 1fr;
    }

    .topbar {

        display: block;
    }
}

</style>

</head>


<body>


<!-- =========================
     SIDEBAR
========================= -->

<div class="sidebar">

    <div class="logo">
        🐾 Pet Shop
    </div>


    <div class="admin-name">

        👤 Admin

    </div>


    <div class="menu">

        <a href="admin_dashboard.php" class="active">
            🏠 Dashboard
        </a>

        <a href="admin_pets.php">
            🐶 Manage Pets
        </a>

        <a href="admin_accessories.php">
            🛍️ Manage Accessories
        </a>

        <a href="admin_orders.php">
            📦 Orders
        </a>

        <a href="admin_users.php">
            👥 Users
        </a>

        <a href="contact_messages.php">
            ✉️ Messages
        </a>

    </div>


    <div class="logout">

        <a href="admin_logout.php">
            Logout
        </a>

    </div>

</div>


<!-- =========================
     MAIN CONTENT
========================= -->

<div class="main">


<!-- TOP BAR -->

<div class="topbar">

    <div>

        <h1>Admin Dashboard</h1>

        <p>
            Welcome back, Admin 👋
        </p>

    </div>

    <div>

        🛡️ Administrator

    </div>

</div>


<!-- =========================
     DASHBOARD CARDS
========================= -->

<div class="cards">


<!-- PETS -->

<div class="card">

<div class="card-top">

<div>

<h2>
<?php echo $pet_count; ?>
</h2>

<p>Total Pets</p>

</div>

<div class="card-icon">
🐶
</div>

</div>

</div>


<!-- ACCESSORIES -->

<div class="card">

<div class="card-top">

<div>

<h2>
<?php echo $accessory_count; ?>
</h2>

<p>Accessories</p>

</div>

<div class="card-icon">
🛍️
</div>

</div>

</div>


<!-- ORDERS -->

<div class="card">

<div class="card-top">

<div>

<h2>
<?php echo $order_count; ?>
</h2>

<p>Total Orders</p>

</div>

<div class="card-icon">
📦
</div>

</div>

</div>


<!-- USERS -->

<div class="card">

<div class="card-top">

<div>

<h2>
<?php echo $user_count; ?>
</h2>

<p>Registered Users</p>

</div>

<div class="card-icon">
👥
</div>

</div>

</div>


</div>


<!-- =========================
     ORDERS LIST
========================= -->

<div class="section">

<div class="section-header">

<h2>
📦 Recent Orders
</h2>

<a href="admin_orders.php" class="view-btn">
View All Orders
</a>

</div>


<div class="table-container">

<?php

if ($orders && mysqli_num_rows($orders) > 0) {

?>

<table>

<thead>

<tr>

<th>Order ID</th>

<th>Customer</th>

<th>Phone</th>

<th>Amount</th>

<th>Payment</th>

<th>Status</th>

<th>Date</th>

</tr>

</thead>


<tbody>

<?php

while ($order = mysqli_fetch_assoc($orders)) {

    $status = strtolower($order['status']);

    $status_class = "status-pending";

    if ($status == "confirmed") {
        $status_class = "status-confirmed";
    }

    elseif ($status == "completed") {
        $status_class = "status-completed";
    }

    elseif ($status == "cancelled") {
        $status_class = "status-cancelled";
    }

?>

<tr>

<td>

<strong>
#<?php echo $order['id']; ?>
</strong>

</td>


<td>

<?php echo htmlspecialchars($order['customer_name']); ?>

</td>


<td>

<?php echo htmlspecialchars($order['phone']); ?>

</td>


<td>

<strong>

₹<?php echo number_format($order['total_amount'], 2); ?>

</strong>

</td>


<td>

<?php echo htmlspecialchars($order['payment_method']); ?>

</td>


<td>

<span class="status <?php echo $status_class; ?>">

<?php echo htmlspecialchars($order['status']); ?>

</span>

</td>


<td>

<?php echo date("d-m-Y", strtotime($order['order_date'])); ?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<?php

} else {

?>

<div class="empty">

<div class="empty-icon">
📦
</div>

<h3>No Orders Yet</h3>

<p>
Orders placed by customers will appear here.
</p>

</div>

<?php

}

?>

</div>

</div>


<!-- =========================
     QUICK ACTIONS
========================= -->

<div class="section">

<div class="section-header">

<h2>
⚡ Quick Actions
</h2>

</div>


<div class="quick-actions">


<a href="admin_pets.php" class="quick">

<div class="quick-icon">
🐶
</div>

<strong>
Manage Pets
</strong>

<span>
Add, edit or remove pets
</span>

</a>


<a href="admin_accessories.php" class="quick">

<div class="quick-icon">
🛍️
</div>

<strong>
Manage Accessories
</strong>

<span>
Manage pet accessories
</span>

</a>


<a href="admin_orders.php" class="quick">

<div class="quick-icon">
📦
</div>

<strong>
Manage Orders
</strong>

<span>
View customer orders
</span>

</a>


</div>

</div>


</div>


</body>

</html>