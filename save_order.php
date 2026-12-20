```php
<?php

session_start();

/* =========================
   CHECK CART
========================= */

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {

    header("Location: cart.php");
    exit();

}


/* =========================
   GET PAYMENT DETAILS
========================= */

$customer_name = $_POST['customer_name'] ?? '';
$phone         = $_POST['phone'] ?? '';
$address       = $_POST['address'] ?? '';
$payment       = $_POST['payment'] ?? '';


/* =========================
   VALIDATION
========================= */

if (
    empty($customer_name) ||
    empty($phone) ||
    empty($address) ||
    empty($payment)
) {

    echo "<script>
            alert('Please fill all details.');
            window.location='payment.php';
          </script>";

    exit();

}


/* =========================
   CART
========================= */

$cart = $_SESSION['cart'];


/* =========================
   CALCULATE TOTAL
========================= */

$total = 0;

foreach ($cart as $pet) {

    $total += (float)($pet['price'] ?? 0);

}


/* =========================
   CREATE ORDER ID
========================= */

$order_id = "ORD" . rand(10000, 99999);


/* =========================
   DATE & TIME
========================= */

$order_date = date("d-m-Y h:i A");


/* =========================
   CREATE ORDER
========================= */

$order = [

    "order_id" => $order_id,

    "customer_name" => $customer_name,

    "phone" => $phone,

    "address" => $address,

    "payment" => $payment,

    "date" => $order_date,

    "items" => $cart,

    "total" => $total,

    "status" => "Order Placed"

];


/* =========================
   SAVE ORDER
========================= */

if (!isset($_SESSION['orders'])) {

    $_SESSION['orders'] = [];

}

$_SESSION['orders'][] = $order;


/* =========================
   SAVE LAST ORDER
========================= */

$_SESSION['last_order'] = $order;


/* =========================
   EMPTY CART
========================= */

$_SESSION['cart'] = [];


/* =========================
   GO TO SUCCESS PAGE
========================= */

header("Location: order_success.php");

exit();

?>
```
