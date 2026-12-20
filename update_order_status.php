<?php
session_start();
include("config.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_POST['order_id'];
$status = $_POST['status'];

$sql = "UPDATE orders SET status='$status' WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    header("Location: admin_dashboard.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>