<?php
session_start();
include("config.php"); // database connection

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM pets WHERE id='$id'");
$pet = mysqli_fetch_assoc($result);

if ($pet) {
    $_SESSION['cart'][] = $pet;
}

header("Location: cart.php");
exit();
?>
