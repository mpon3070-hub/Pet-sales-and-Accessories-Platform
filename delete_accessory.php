```php
<?php

session_start();

include("config.php");


/* =========================
   CHECK ID
========================= */

if (!isset($_GET["id"])) {

    header("Location: accessories.php");

    exit();

}


/* =========================
   GET ID
========================= */

$id = intval($_GET["id"]);


/* =========================
   DELETE ACCESSORY
========================= */

$sql = "DELETE FROM accessories WHERE id='$id'";


if (mysqli_query($conn, $sql)) {

    header("Location: accessories.php");

    exit();

} else {

    echo "Error deleting accessory: "
         . mysqli_error($conn);

}

?>
```
