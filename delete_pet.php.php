```php
<?php

session_start();

include("config.php");


/* =========================
   CHECK PET ID
========================= */

if (!isset($_GET["id"])) {

    header("Location: pets.php");

    exit();

}


/* =========================
   GET ID
========================= */

$id = intval($_GET["id"]);


/* =========================
   DELETE PET
========================= */

$sql = "DELETE FROM pets WHERE id='$id'";


if (mysqli_query($conn, $sql)) {

    header("Location: pets.php");

    exit();

} else {

    echo "Error deleting pet: " . mysqli_error($conn);

}

?>
```
