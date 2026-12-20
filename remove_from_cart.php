```php
<?php

session_start();

/*
    Check whether cart exists
*/

if (!isset($_SESSION['cart'])) {

    $_SESSION['cart'] = [];

}


/*
    Check whether index is received
*/

if (isset($_GET['index'])) {

    $index = (int) $_GET['index'];


    /*
        Check whether selected item
        exists in cart
    */

    if (array_key_exists($index, $_SESSION['cart'])) {

        // Remove selected pet
        unset($_SESSION['cart'][$index]);


        /*
            Re-arrange cart indexes

            Example:
            0,1,2

            Remove 1

            Becomes:
            0,2

            array_values makes:
            0,1
        */

        $_SESSION['cart'] = array_values(
            $_SESSION['cart']
        );

    }

}


/*
    Go back to cart page
*/

header("Location: cart.php");

exit();

?>
```
