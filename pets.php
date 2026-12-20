<?php

session_start();

/* =========================
   DATABASE CONNECTION
========================= */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "petshop"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


/* =========================
   CREATE CART
========================= */

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


/* =========================
   CREATE WISHLIST
========================= */

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}


/* =========================
   GET PETS FROM DATABASE
========================= */

$pets = [];

$sql = "SELECT id, pet_name, breed, age, price, description, image
        FROM pets
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($result)) {

    $pets[] = [
        "id" => $row["id"],
        "name" => $row["pet_name"],
        "breed" => $row["breed"],
        "age" => $row["age"],
        "price" => $row["price"],
        "description" => $row["description"],
        "image" => $row["image"] ?? "pet3.jpg"
    ];
}


/* =========================
   ADD TO CART
========================= */

if (isset($_GET['add'])) {

    $id = (int) $_GET['add'];

    foreach ($pets as $pet) {

        if ($pet['id'] == $id) {

            $_SESSION['cart'][] = [

                "id" => $pet['id'],

                "name" => $pet['name'],

                "price" => $pet['price'],

                "type" => "Pet",

                "breed" => $pet['breed'],

                "age" => $pet['age'],

                "image" => $pet['image']

            ];

            break;
        }
    }

    header("Location: pets.php?added=1");

    exit();
}


/* =========================
   ADD TO WISHLIST
========================= */

if (isset($_GET['wishlist'])) {

    $id = (int) $_GET['wishlist'];

    foreach ($pets as $pet) {

        if ($pet['id'] == $id) {

            $already = false;

            foreach ($_SESSION['wishlist'] as $item) {

                if ($item['id'] == $id) {

                    $already = true;

                    break;
                }
            }

            if (!$already) {

                $_SESSION['wishlist'][] = [

                    "id" => $pet['id'],

                    "name" => $pet['name'],

                    "price" => $pet['price'],

                    "breed" => $pet['breed'],

                    "age" => $pet['age'],

                    "image" => $pet['image']

                ];
            }

            break;
        }
    }

    header("Location: pets.php?wish=1");

    exit();
}


/* =========================
   SEARCH
========================= */

$search = $_GET['search'] ?? '';

$selected_breed = $_GET['breed'] ?? '';

$selected_age = $_GET['age'] ?? '';


/* =========================
   FILTER PETS
========================= */

$filtered_pets = [];

foreach ($pets as $pet) {

    $match_search = true;

    $match_breed = true;

    $match_age = true;


    /* SEARCH NAME / BREED */

    if ($search != '') {

        $search_text = strtolower($search);

        $pet_name = strtolower($pet['name']);

        $pet_breed = strtolower($pet['breed']);

        if (
            strpos($pet_name, $search_text) === false &&
            strpos($pet_breed, $search_text) === false
        ) {

            $match_search = false;
        }
    }


    /* BREED FILTER */

    if ($selected_breed != '') {

        if ($pet['breed'] != $selected_breed) {

            $match_breed = false;
        }
    }


    /* AGE FILTER */

    if ($selected_age != '') {

        if ($pet['age'] != $selected_age) {

            $match_age = false;
        }
    }


    /* FINAL MATCH */

    if (
        $match_search &&
        $match_breed &&
        $match_age
    ) {

        $filtered_pets[] = $pet;
    }
}


/* =========================
   COUNTS
========================= */

$cart_count = count($_SESSION['cart']);

$wishlist_count = count($_SESSION['wishlist']);

?>

<!DOCTYPE html>

<html>

<head>

<title>Available Pets</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    font-family: Arial, sans-serif;

    background: #f4f6f8;
}


/* ================= HEADER ================= */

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

.nav .cart {

    background: green;
}

.nav .wishlist {

    background: #e91e63;
}


/* ================= CONTAINER ================= */

.container {

    width: 90%;

    max-width: 1200px;

    margin: 40px auto;
}

.title {

    text-align: center;

    font-size: 32px;

    font-weight: bold;

    margin-bottom: 25px;
}


/* ================= SEARCH ================= */

.search-box {

    background: white;

    padding: 20px;

    border-radius: 12px;

    margin-bottom: 30px;

    box-shadow: 0 3px 10px #ddd;

    display: flex;

    flex-wrap: wrap;

    gap: 12px;
}

.search-box input,
.search-box select {

    padding: 12px;

    border: 1px solid #ccc;

    border-radius: 7px;

    flex: 1;

    min-width: 180px;
}

.search-btn {

    background: #3498db;

    color: white;

    border: none;

    padding: 12px 25px;

    border-radius: 7px;

    font-weight: bold;

    cursor: pointer;
}

.reset-btn {

    background: #555;

    color: white;

    text-decoration: none;

    padding: 12px 25px;

    border-radius: 7px;

    font-weight: bold;
}


/* ================= MESSAGE ================= */

.message {

    background: #dff5df;

    color: green;

    padding: 15px;

    text-align: center;

    border-radius: 8px;

    margin-bottom: 25px;

    font-weight: bold;
}


/* ================= PET GRID ================= */

.pets {

    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 25px;
}


/* ================= PET CARD ================= */

.pet-card {

    background: white;

    border-radius: 15px;

    padding: 20px;

    text-align: center;

    box-shadow: 0 3px 12px #ddd;

    transition: 0.3s;

    position: relative;
}

.pet-card:hover {

    transform: translateY(-6px);

    box-shadow: 0 8px 20px #ccc;
}


/* ================= SIMPLE HEART ================= */

.heart {

    position: absolute;

    top: 12px;

    right: 12px;

    text-decoration: none;

    font-size: 30px;

    color: #777;

    background: white;

    width: 40px;

    height: 40px;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    box-shadow: 0 2px 6px #ddd;

    z-index: 2;
}

.heart:hover {

    color: #e91e63;

    transform: scale(1.1);
}


/* ================= IMAGE ================= */

.pet-images {

    width: 170px;

    height: 170px;

    margin: auto;

    border-radius: 15px;

    overflow: hidden;
}

.pet-images img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    display: block;
}


/* ================= DETAILS ================= */

.pet-card h2 {

    font-size: 20px;

    margin: 15px 0 8px;
}

.breed {

    color: #777;

    margin: 5px;
}

.age {

    color: #555;

    margin: 5px;
}

.description {

    color: #666;

    font-size: 14px;

    min-height: 40px;

    margin: 10px 0;
}

.price {

    color: green;

    font-size: 22px;

    font-weight: bold;

    margin: 12px 0;
}


/* ================= CART BUTTON ================= */

.add-btn {

    display: block;

    width: 100%;

    background: green;

    color: white;

    text-decoration: none;

    padding: 12px;

    border-radius: 7px;

    font-weight: bold;
}

.add-btn:hover {

    background: darkgreen;
}


/* ================= NO PET ================= */

.no-pet {

    grid-column: 1 / -1;

    background: white;

    padding: 50px;

    text-align: center;

    border-radius: 10px;

    font-size: 20px;

    color: #777;
}


/* ================= MOBILE ================= */

@media(max-width:1000px) {

    .pets {

        grid-template-columns: repeat(3, 1fr);
    }
}

@media(max-width:750px) {

    .pets {

        grid-template-columns: repeat(2, 1fr);
    }

    .header {

        flex-direction: column;

        gap: 15px;
    }
}

@media(max-width:500px) {

    .pets {

        grid-template-columns: 1fr;
    }
}

</style>

</head>


<body>


<!-- ================= HEADER ================= -->

<div class="header">

<h1>

🐾 Pet Sales & Accessories

</h1>


<div class="nav">

<a href="dashboard.php">

🏠 Dashboard

</a>


<a
    href="wishlist.php"
    class="wishlist"
>

❤️ Wishlist

(<?php echo $wishlist_count; ?>)

</a>


<a
    href="cart.php"
    class="cart"
>

🛒 Cart

(<?php echo $cart_count; ?>)

</a>

</div>

</div>


<!-- ================= MAIN ================= -->

<div class="container">


<div class="title">

🐶 Available Pets

</div>


<!-- ================= MESSAGE ================= -->

<?php if (isset($_GET['added'])) { ?>

<div class="message">

✅ Pet added to cart successfully!

</div>

<?php } ?>


<?php if (isset($_GET['wish'])) { ?>

<div class="message">

❤️ Pet added to wishlist!

</div>

<?php } ?>


<!-- ================= SEARCH ================= -->

<form
    method="GET"
    class="search-box"
>

<input
    type="text"
    name="search"
    placeholder="🔍 Search pet name or breed..."
    value="<?php echo htmlspecialchars($search); ?>"
>


<select name="breed">

<option value="">

🐾 All Breeds

</option>

<?php

$breeds = [];

foreach ($pets as $pet) {

    if (!in_array($pet['breed'], $breeds)) {

        $breeds[] = $pet['breed'];
    }
}

foreach ($breeds as $breed) {

?>

<option
    value="<?php echo htmlspecialchars($breed); ?>"

<?php

if ($selected_breed == $breed) {

    echo "selected";
}

?>

>

<?php echo htmlspecialchars($breed); ?>

</option>

<?php } ?>

</select>


<select name="age">

<option value="">

🎂 All Ages

</option>

<?php

$ages = [];

foreach ($pets as $pet) {

    if (!in_array($pet['age'], $ages)) {

        $ages[] = $pet['age'];
    }
}

foreach ($ages as $age) {

?>

<option
    value="<?php echo htmlspecialchars($age); ?>"

<?php

if ($selected_age == $age) {

    echo "selected";
}

?>

>

<?php echo htmlspecialchars($age); ?>

</option>

<?php } ?>

</select>


<button
    type="submit"
    class="search-btn"
>

🔍 Search

</button>


<a
    href="pets.php"
    class="reset-btn"
>

↻ Reset

</a>

</form>


<!-- ================= PETS ================= -->

<div class="pets">

<?php

if (count($filtered_pets) > 0) {

    foreach ($filtered_pets as $pet) {

?>

<div class="pet-card">


<!-- SIMPLE HEART -->

<a
    href="pets.php?wishlist=<?php echo $pet['id']; ?>"
    class="heart"
    title="Add to Wishlist"
>

♡
</a>


<!-- ================= PET IMAGE ================= -->

<div class="pet-images">

    <img
        src="images/<?php echo htmlspecialchars($pet['image']); ?>"
        width="170"
        height="170"
        alt="<?php echo htmlspecialchars($pet['name']); ?>"
    >

</div>


<!-- NAME -->

<h2>

<?php echo htmlspecialchars($pet['name']); ?>

</h2>


<!-- BREED -->

<div class="breed">

Breed:
<?php echo htmlspecialchars($pet['breed']); ?>

</div>


<!-- AGE -->

<div class="age">

Age:
<?php echo htmlspecialchars($pet['age']); ?>

</div>


<!-- DESCRIPTION -->

<div class="description">

<?php echo htmlspecialchars($pet['description']); ?>

</div>


<!-- PRICE -->

<div class="price">

₹<?php echo number_format($pet['price']); ?>

</div>


<!-- CART -->

<a
    href="pets.php?add=<?php echo $pet['id']; ?>"
    class="add-btn"
>

🛒 Add to Cart

</a>


</div>

<?php

    }

} else {

?>

<div class="no-pet">

😔 No pets found.

<br><br>

</div>

<?php

}

?>

</div>

</div>

</body>

</html>