<?php

session_start();

/* =========================
   CREATE WISHLIST
========================= */

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}


/* =========================
   REMOVE FROM WISHLIST
========================= */

if (isset($_GET['remove'])) {

    $remove_id = (int) $_GET['remove'];

    foreach ($_SESSION['wishlist'] as $key => $item) {

        if ($item['id'] == $remove_id) {

            unset($_SESSION['wishlist'][$key]);

        }
    }

    $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);

    header("Location: wishlist.php");

    exit();
}


/* =========================
   WISHLIST
========================= */

$wishlist = $_SESSION['wishlist'];

?>

<!DOCTYPE html>

<html>

<head>

<title>My Wishlist</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    font-family: Arial, sans-serif;

    background: #f4f6f8;
    background-image: url("images/pet8.jpg");
            
            
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: #333;

}


/* HEADER */

.header {

    background: #222;

    color: white;

    padding: 20px 40px;

    display: flex;

    justify-content: space-between;

    align-items: center;

}

.header h1 {
    margin: 0;
}

.nav a {

    color: white;

    text-decoration: none;

    padding: 10px 15px;

    margin-left: 8px;

    border-radius: 6px;

    background: #3498db;

}


/* CONTAINER */

.container {

    width: 90%;

    max-width: 1200px;

    margin: 40px auto;

}

.title {

    text-align: center;

    font-size: 32px;

    font-weight: bold;

    margin-bottom: 30px;

}


/* GRID */

.wishlist {

    display: grid;

    grid-template-columns:
    repeat(4, 1fr);

    gap: 25px;

}


/* CARD */

.card {

    background: white;

    border-radius: 15px;

    padding: 20px;

    text-align: center;

    box-shadow: 0 3px 12px #ddd;

}


/* IMAGE */

.pet-image {

    width: 170px;

    height: 170px;

    margin: auto;

    border-radius: 15px;

    background: #f0f0f0;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 90px;

}


.card h2 {

    font-size: 20px;

    margin: 15px 0;

}


.breed {

    color: #777;

}


.age {

    color: #555;

    margin: 8px 0;

}


.price {

    color: green;

    font-size: 22px;

    font-weight: bold;

    margin: 12px;

}


/* BUTTON */

.btn {

    display: block;

    width: 100%;

    padding: 12px;

    margin-top: 10px;

    border-radius: 7px;

    text-decoration: none;

    color: white;

    font-weight: bold;

}


/* REMOVE */

.remove {

    background: #e74c3c;

}

.remove:hover {

    background: #c0392b;

}


/* CART */

.cart {

    background: green;

}

.cart:hover {

    background: darkgreen;

}


/* EMPTY */

.empty {

    background: white;

    padding: 50px;

    text-align: center;

    border-radius: 12px;

    font-size: 20px;

    color: #777;

}


/* MOBILE */

@media(max-width:1000px) {

    .wishlist {

        grid-template-columns:
        repeat(3, 1fr);

    }

}

@media(max-width:750px) {

    .wishlist {

        grid-template-columns:
        repeat(2, 1fr);

    }

}

@media(max-width:500px) {

    .wishlist {

        grid-template-columns: 1fr;

    }

    .header {

        flex-direction: column;

        gap: 15px;

    }

}

</style>

</head>


<body>


<!-- HEADER -->

<div class="header">

<h1>

❤️ My Wishlist

</h1>


<div class="nav">

<a href="pets.php">

🐶 Pets

</a>


<a href="cart.php">

🛒 Cart

</a>

</div>

</div>


<!-- MAIN -->

<div class="container">


<div class="title">

❤️ Favourite Pets

</div>


<?php if (count($wishlist) > 0) { ?>


<div class="wishlist">


<?php foreach ($wishlist as $pet) { ?>


<div class="card">


<!-- IMAGE -->

<div class="pet-image">

<?php

echo $pet['emoji'] ?? "🐶";

?>

</div>


<!-- NAME -->

<h2>

<?php

echo htmlspecialchars(
    $pet['name']
);

?>

</h2>


<!-- BREED -->

<div class="breed">

Breed:

<?php

echo htmlspecialchars(
    $pet['breed']
);

?>

</div>


<!-- AGE -->

<div class="age">

Age:

<?php

echo htmlspecialchars(
    $pet['age']
);

?>

</div>


<!-- PRICE -->

<div class="price">

₹<?php

echo number_format(
    $pet['price']
);

?>

</div>


<!-- REMOVE -->

<a

href="wishlist.php?remove=<?php echo $pet['id']; ?>"

class="btn remove"

>

❌ Remove

</a>


<!-- ADD TO CART -->

<a

href="pets.php?add=<?php echo $pet['id']; ?>"

class="btn cart"

>

🛒 Add to Cart

</a>


</div>


<?php } ?>


</div>


<?php } else { ?>


<div class="empty">

❤️ Your wishlist is empty.

<br><br>

<a href="pets.php">

Browse Pets

</a>

</div>


<?php } ?>


</div>


</body>

</html>