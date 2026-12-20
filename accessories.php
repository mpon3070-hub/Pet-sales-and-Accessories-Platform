```php
<?php
session_start();

/* =========================
   DATABASE CONNECTION
========================= */
$conn = mysqli_connect("localhost", "root", "", "petshop");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

/* =========================
   CART
========================= */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* =========================
   WISHLIST
========================= */
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

/* =========================
   IMAGE MAPPING
========================= */
$imageMap = [
    "Dog Food"      => "dogfood.jpg",
    "Cat Food"      => "catfood.jpg",
    "Pet Collar"    => "dogcollar.jpg",
    "Pet Bowl"      => "petbowl.jpg",
    "Pet Toy"       => "pettoy.jpg",
    "Pet Leash"     => "pettleash.jpg",
    "Pet Shampoo"   => "petshampoo.jpg",
    "Pet Brush"     => "petbrush.jpg",
    "Dog Bed"       => "dogbed.jpg",
    "Cat Scratcher" => "catscratcher.jpg"
];

/* =========================
   GET ACCESSORIES
========================= */
$sql = "SELECT id, accessory_name, category, price, description
        FROM accessories
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

$accessories = [];

if ($result) {

    while ($row = mysqli_fetch_assoc($result)) {

        $name = trim($row['accessory_name']);

        $image = isset($imageMap[$name])
            ? $imageMap[$name]
            : "default.jpg";

        $accessories[] = [
            "id"          => $row['id'],
            "name"        => $name,
            "category"    => $row['category'],
            "price"       => $row['price'],
            "description" => $row['description'],
            "image"       => $image
        ];
    }
}

/* =========================
   ADD TO CART
========================= */
if (isset($_GET['add'])) {

    $id = intval($_GET['add']);

    foreach ($accessories as $item) {

        if ($item['id'] == $id) {

            $_SESSION['cart'][] = [
                "id"          => $item['id'],
                "name"        => $item['name'],
                "price"       => $item['price'],
                "category"    => $item['category'],
                "description" => $item['description'],
                "image"       => $item['image'],
                "type"        => "Accessory"
            ];

            break;
        }
    }

    header("Location: accessories.php");
    exit();
}

/* =========================
   WISHLIST
========================= */
if (isset($_GET['wishlist'])) {

    $id = intval($_GET['wishlist']);

    $found = false;

    foreach ($_SESSION['wishlist'] as $key => $wish) {

        if (
            isset($wish['id']) &&
            $wish['id'] == $id &&
            isset($wish['type']) &&
            $wish['type'] == "Accessory"
        ) {

            unset($_SESSION['wishlist'][$key]);

            $found = true;
            break;
        }
    }

    /* ADD WISHLIST */
    if (!$found) {

        foreach ($accessories as $item) {

            if ($item['id'] == $id) {

                $_SESSION['wishlist'][] = [
                    "id"          => $item['id'],
                    "name"        => $item['name'],
                    "price"       => $item['price'],
                    "category"    => $item['category'],
                    "description" => $item['description'],
                    "image"       => $item['image'],
                    "type"        => "Accessory"
                ];

                break;
            }
        }
    }

    header("Location: accessories.php");
    exit();
}

/* =========================
   SEARCH
========================= */
$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : "";

/* =========================
   CATEGORY
========================= */
$categoryFilter = isset($_GET['category'])
    ? trim($_GET['category'])
    : "";

/* =========================
   FILTER ACCESSORIES
========================= */
$filteredAccessories = [];

foreach ($accessories as $item) {

    $searchMatch = true;
    $categoryMatch = true;

    /* SEARCH */
    if ($search != "") {

        $text = strtolower(
            $item['name'] . " " .
            $item['category'] . " " .
            $item['description']
        );

        if (strpos($text, strtolower($search)) === false) {
            $searchMatch = false;
        }
    }

    /* CATEGORY */
    if (
        $categoryFilter != "" &&
        strtolower($item['category']) != strtolower($categoryFilter)
    ) {
        $categoryMatch = false;
    }

    if ($searchMatch && $categoryMatch) {
        $filteredAccessories[] = $item;
    }
}

/* =========================
   COUNTS
========================= */
$cartCount = count($_SESSION['cart']);
$wishlistCount = count($_SESSION['wishlist']);

/* =========================
   CATEGORIES
========================= */
$categories = [];

foreach ($accessories as $item) {

    if (!in_array($item['category'], $categories)) {
        $categories[] = $item['category'];
    }
}

sort($categories);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Pet Accessories</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f8ff;
    color: #1e293b;
}

/* HEADER */

.header {
    width: 100%;
    background: white;
    padding: 18px 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo {
    font-size: 25px;
    font-weight: bold;
    color: #1769e0;
}

.logo span {
    color: #111827;
}

.nav {
    display: flex;
    gap: 12px;
}

.nav a {
    text-decoration: none;
    color: #334155;
    font-weight: bold;
    padding: 10px 16px;
    border-radius: 10px;
    transition: 0.3s;
}

.nav a:hover {
    background: #e8f1ff;
    color: #1769e0;
}

/* HERO */

.hero {
    margin: 30px 6%;
    padding: 45px 40px;
    border-radius: 25px;
    background: linear-gradient(
        135deg,
        #1769e0,
        #4f8df7
    );
    color: white;
    box-shadow: 0 15px 35px rgba(23,105,224,0.25);
}

.hero h1 {
    font-size: 38px;
    margin-bottom: 12px;
}

.hero p {
    font-size: 17px;
    opacity: 0.95;
}

/* FILTER */

.filter-box {
    margin: 30px 6%;
    background: white;
    padding: 20px;
    border-radius: 18px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
}

.search-form {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.search-form input,
.search-form select {
    padding: 13px 15px;
    border: 1px solid #dbe4f0;
    border-radius: 10px;
    font-size: 15px;
    outline: none;
}

.search-form input {
    flex: 1;
    min-width: 220px;
}

.search-form input:focus,
.search-form select:focus {
    border-color: #1769e0;
}

.search-btn {
    border: none;
    padding: 13px 25px;
    background: #1769e0;
    color: white;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
}

.search-btn:hover {
    background: #0f56bf;
}

/* SECTION TITLE */

.section-title {
    margin: 35px 6% 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.section-title h2 {
    font-size: 27px;
}

.section-title span {
    color: #64748b;
}

/* PRODUCT GRID */

.products {
    width: 88%;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(
        auto-fit,
        minmax(250px, 1fr)
    );
    gap: 25px;
    padding-bottom: 50px;
}

/* CARD */

.card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 7px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-7px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.14);
}

/* IMAGE */

.image-box {
    width: 100%;
    height: 220px;
    background: #f8fbff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 15px;
}

.image-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 15px;
    transition: 0.3s;
}

.card:hover .image-box img {
    transform: scale(1.05);
}

/* WISHLIST */

.heart {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    font-size: 22px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.12);
    z-index: 5;
}

.heart:hover {
    transform: scale(1.1);
}

/* CONTENT */

.card-content {
    padding: 20px;
}

.category {
    display: inline-block;
    background: #e8f1ff;
    color: #1769e0;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 10px;
}

.card h3 {
    font-size: 20px;
    margin-bottom: 8px;
    color: #111827;
}

.description {
    font-size: 14px;
    color: #64748b;
    line-height: 1.5;
    min-height: 42px;
}

.bottom {
    margin-top: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.price {
    font-size: 20px;
    font-weight: bold;
    color: #1769e0;
}

.cart-btn {
    text-decoration: none;
    background: #1769e0;
    color: white;
    padding: 10px 15px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.cart-btn:hover {
    background: #0f56bf;
}

/* NO PRODUCTS */

.no-products {
    width: 88%;
    margin: 30px auto;
    background: white;
    padding: 50px;
    border-radius: 20px;
    text-align: center;
    color: #64748b;
}

/* FOOTER */

.footer {
    background: #111827;
    color: white;
    text-align: center;
    padding: 25px;
    margin-top: 30px;
}

/* MOBILE */

@media(max-width: 700px) {

    .header {
        flex-direction: column;
        gap: 15px;
    }

    .nav {
        flex-wrap: wrap;
        justify-content: center;
    }

    .hero {
        margin: 20px;
        padding: 30px 25px;
    }

    .hero h1 {
        font-size: 28px;
    }

    .filter-box {
        margin: 20px;
    }

    .section-title {
        margin: 25px 20px 15px;
    }

    .products {
        width: 90%;
        grid-template-columns: 1fr;
    }
}

</style>

</head>

<body>

<!-- HEADER -->

<header class="header">

    <div class="logo">
        🐾 Pet<span>Care</span>
    </div>

    <nav class="nav">

        <a href="dashboard.php">
            🏠 Dashboard
        </a>

        <a href="wishlist.php">
            ❤️ Wishlist
            (<?php echo $wishlistCount; ?>)
        </a>

        <a href="cart.php">
            🛒 Cart
            (<?php echo $cartCount; ?>)
        </a>

    </nav>

</header>

<!-- HERO -->

<section class="hero">

    <h1>Pet Accessories 🐾</h1>

    <p>
        Find everything your lovely pets need
        for food, grooming, toys and comfort.
    </p>

</section>

<!-- SEARCH -->

<div class="filter-box">

    <form method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search accessories..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="category">

            <option value="">
                All Categories
            </option>

            <?php foreach ($categories as $cat): ?>

                <option
                    value="<?php echo htmlspecialchars($cat); ?>"
                    <?php
                    if (
                        strtolower($categoryFilter)
                        ==
                        strtolower($cat)
                    ) {
                        echo "selected";
                    }
                    ?>
                >

                    <?php echo htmlspecialchars($cat); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button
            type="submit"
            class="search-btn"
        >
            🔍 Search
        </button>

    </form>

</div>

<!-- TITLE -->

<div class="section-title">

    <h2>Our Accessories</h2>

    <span>
        <?php echo count($filteredAccessories); ?>
        products found
    </span>

</div>

<!-- PRODUCTS -->

<?php if (count($filteredAccessories) > 0): ?>

<div class="products">

<?php foreach ($filteredAccessories as $item): ?>

    <?php

    /* CHECK WISHLIST */

    $isWishlisted = false;

    foreach ($_SESSION['wishlist'] as $wish) {

        if (
            isset($wish['id']) &&
            $wish['id'] == $item['id'] &&
            isset($wish['type']) &&
            $wish['type'] == "Accessory"
        ) {
            $isWishlisted = true;
            break;
        }
    }

    ?>

    <div class="card">

        <!-- HEART -->

        <a
            href="?wishlist=<?php echo $item['id']; ?>"
            class="heart"
            title="Wishlist"
        >

            <?php
            echo $isWishlisted ? "❤️" : "♡";
            ?>

        </a>

        <!-- IMAGE -->

        <div class="image-box">

            <img
                src="./images/<?php echo htmlspecialchars($item['image']); ?>"
                alt=""
            >

        </div>

        <!-- CONTENT -->

        <div class="card-content">

            <span class="category">

                <?php
                echo htmlspecialchars($item['category']);
                ?>

            </span>

            <h3>

                <?php
                echo htmlspecialchars($item['name']);
                ?>

            </h3>

            <p class="description">

                <?php
                echo htmlspecialchars(
                    $item['description']
                );
                ?>

            </p>

            <div class="bottom">

                <div class="price">

                    ₹<?php
                    echo number_format(
                        $item['price'],
                        2
                    );
                    ?>

                </div>

                <a
                    href="?add=<?php echo $item['id']; ?>"
                    class="cart-btn"
                >

                    🛒 Add to Cart

                </a>

            </div>

        </div>

    </div>

<?php endforeach; ?>

</div>

<?php else: ?>

<div class="no-products">

    <h2>😔 No Accessories Found</h2>

    <p>
        Try another search or category.
    </p>

</div>

<?php endif; ?>

<!-- FOOTER -->

<footer class="footer">

    <p>
        © 2026 PetCare | Online Pet Sales & Accessories
    </p>

</footer>

</body>
</html>
