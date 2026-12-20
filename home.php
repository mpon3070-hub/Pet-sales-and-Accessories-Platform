<?php
session_start();

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pet Shop Home</title>

<style>
body{
    font-family: Arial;
    text-align:center;
    background:#f2f2f2;
}

h1{
    color:green;
}

a{
    display:inline-block;
    padding:10px 20px;
    margin:10px;
    background:green;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>

<body>

<h1>Welcome To Pet Shop</h1>

<p>Login Successfully</p>

<a href="products.php">View Products</a>

<a href="logout.php">Logout</a>

</body>
</html>