<?php

session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include("config.php");

$message = "";


/* =========================
   DELETE ACCESSORY
========================= */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $sql = "DELETE FROM accessories WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {

            $message = "Accessory deleted successfully!";

        } else {

            $message = "Delete Error: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);

    } else {

        $message = "SQL Error: " . mysqli_error($conn);
    }
}


/* =========================
   ADD ACCESSORY
========================= */

if (isset($_POST['add_accessory'])) {

    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);


    $sql = "INSERT INTO accessories
            (accessory_name, category, price, description)
            VALUES (?, ?, ?, ?)";


    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "ssds",
            $name,
            $category,
            $price,
            $description
        );


        if (mysqli_stmt_execute($stmt)) {

            $message = "Accessory added successfully!";

        } else {

            $message = "Insert Error: " . mysqli_stmt_error($stmt);
        }


        mysqli_stmt_close($stmt);

    } else {

        $message = "SQL Error: " . mysqli_error($conn);
    }
}


/* =========================
   GET ACCESSORIES
========================= */

$accessories = mysqli_query(
    $conn,
    "SELECT id, accessory_name, category, price, description
     FROM accessories
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Manage Accessories</title>


<style>

/* =========================
   RESET
========================= */

* {
    box-sizing: border-box;
}


/* =========================
   BODY
========================= */

body {

    margin: 0;

    font-family: Arial, sans-serif;

    background: #f1f5f9;

    color: #172554;
}


/* =========================
   HEADER
========================= */

.header {

    background: #172554;

    color: white;

    padding: 22px 30px;

    box-shadow:
        0 4px 15px
        rgba(23,37,84,0.18);
}

.header h1 {

    margin: 0;

    font-size: 27px;
}


/* =========================
   CONTAINER
========================= */

.container {

    width: 95%;

    max-width: 1200px;

    margin: 30px auto;
}


/* =========================
   BACK BUTTON
========================= */

.back-btn {

    display: inline-block;

    margin-bottom: 20px;

    background: #334155;

    color: white;

    padding: 11px 18px;

    border-radius: 8px;

    text-decoration: none;

    transition: 0.3s;
}

.back-btn:hover {

    background: #1e293b;

    transform: translateY(-2px);
}


/* =========================
   MESSAGE
========================= */

.message {

    background: #dcfce7;

    color: #166534;

    padding: 14px 18px;

    border-radius: 10px;

    margin-bottom: 20px;

    font-weight: bold;

    border-left: 5px solid #16a34a;
}


/* =========================
   CARD
========================= */

.card {

    background: white;

    padding: 25px;

    border-radius: 16px;

    box-shadow:
        0 5px 20px
        rgba(0,0,0,0.07);

    margin-bottom: 25px;

    border: 1px solid #e2e8f0;
}

.card h2 {

    margin-top: 0;

    margin-bottom: 20px;

    color: #172554;
}


/* =========================
   FORM
========================= */

.form-grid {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 18px;
}


.form-group label {

    display: block;

    font-weight: bold;

    margin-bottom: 7px;

    color: #334155;
}


.form-group input,
.form-group textarea {

    width: 100%;

    padding: 12px;

    border: 1px solid #cbd5e1;

    border-radius: 8px;

    font-size: 15px;

    outline: none;

    font-family: Arial, sans-serif;
}


.form-group input:focus,
.form-group textarea:focus {

    border-color: #2563eb;

    box-shadow:
        0 0 0 3px
        rgba(37,99,235,0.10);
}


.form-group textarea {

    height: 90px;

    resize: vertical;
}


.full {

    grid-column: 1 / -1;
}


/* =========================
   ADD BUTTON
========================= */

.add-btn {

    margin-top: 15px;

    padding: 13px 25px;

    border: none;

    border-radius: 8px;

    background: #2563eb;

    color: white;

    font-size: 15px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;
}


.add-btn:hover {

    background: #1d4ed8;

    transform: translateY(-2px);
}


/* =========================
   TABLE CONTAINER
========================= */

.table-container {

    width: 100%;

    overflow-x: auto;
}


/* =========================
   TABLE
========================= */

table {

    width: 100%;

    border-collapse: collapse;

    min-width: 850px;
}


th {

    background: #eff6ff;

    color: #172554;

    padding: 14px;

    text-align: left;

    font-size: 14px;
}


td {

    padding: 14px;

    border-bottom:
        1px solid #e2e8f0;

    color: #475569;

    vertical-align: middle;
}


tbody tr {

    transition: 0.2s;
}


tbody tr:hover {

    background: #f8fafc;
}


td strong {

    color: #172554;
}


/* =========================
   PRICE
========================= */

.price {

    color: #2563eb;

    font-weight: bold;

    white-space: nowrap;
}


/* =========================
   ACTION
========================= */

.action-buttons {

    display: flex;

    gap: 8px;
}


/* =========================
   DELETE BUTTON
========================= */

.delete-btn {

    display: inline-block;

    background: #dc2626;

    color: white;

    padding: 9px 14px;

    border-radius: 7px;

    text-decoration: none;

    font-size: 13px;

    font-weight: bold;

    transition: 0.3s;
}


.delete-btn:hover {

    background: #b91c1c;

    transform: translateY(-2px);
}


/* =========================
   EMPTY
========================= */

.empty {

    text-align: center;

    padding: 50px;

    color: #64748b;
}


.empty-icon {

    font-size: 50px;

    margin-bottom: 10px;
}


.empty h3 {

    color: #334155;

    margin-bottom: 8px;
}


/* =========================
   MOBILE
========================= */

@media(max-width: 700px) {

    .form-grid {

        grid-template-columns: 1fr;
    }

    .full {

        grid-column: auto;
    }

    .header {

        padding: 20px;
    }

    .header h1 {

        font-size: 23px;
    }

    .container {

        width: 92%;
    }

}

</style>

</head>


<body>


<!-- =========================
     HEADER
========================= -->

<div class="header">

    <h1>
        🛍️ Manage Accessories
    </h1>

</div>


<div class="container">


<!-- =========================
     BACK
========================= -->

<a
    href="admin_dashboard.php"
    class="back-btn"
>

    ← Back to Dashboard

</a>


<!-- =========================
     MESSAGE
========================= -->

<?php if ($message != "") { ?>

<div class="message">

    <?php
    echo htmlspecialchars($message);
    ?>

</div>

<?php } ?>


<!-- =========================
     ADD ACCESSORY
========================= -->

<div class="card">

<h2>
    ➕ Add New Accessory
</h2>


<form method="POST">


<div class="form-grid">


<!-- ACCESSORY NAME -->

<div class="form-group">

<label>
    Accessory Name
</label>

<input
    type="text"
    name="name"
    placeholder="Example: Dog Collar"
    required
>

</div>


<!-- CATEGORY -->

<div class="form-group">

<label>
    Category
</label>

<input
    type="text"
    name="category"
    placeholder="Example: Collar"
    required
>

</div>


<!-- PRICE -->

<div class="form-group">

<label>
    Price
</label>

<input
    type="number"
    name="price"
    placeholder="Enter price"
    step="0.01"
    min="0"
    required
>

</div>


<!-- DESCRIPTION -->

<div class="form-group full">

<label>
    Description
</label>

<textarea
    name="description"
    placeholder="Enter accessory description"
></textarea>

</div>


</div>


<!-- ADD BUTTON -->

<button
    type="submit"
    name="add_accessory"
    class="add-btn"
>

    ➕ Add Accessory

</button>


</form>

</div>


<!-- =========================
     ACCESSORY LIST
========================= -->

<div class="card">

<h2>
    📋 Accessory List
</h2>


<div class="table-container">


<?php

if (
    $accessories &&
    mysqli_num_rows($accessories) > 0
) {

?>


<table>


<thead>

<tr>

<th>
    ID
</th>

<th>
    Accessory Name
</th>

<th>
    Category
</th>

<th>
    Price
</th>

<th>
    Description
</th>

<th>
    Action
</th>

</tr>

</thead>


<tbody>


<?php

while (
    $item =
    mysqli_fetch_assoc($accessories)
) {

?>


<tr>


<!-- ID -->

<td>

<?php

echo htmlspecialchars(
    $item['id']
);

?>

</td>


<!-- NAME -->

<td>

<strong>

<?php

echo htmlspecialchars(
    $item['accessory_name']
);

?>

</strong>

</td>


<!-- CATEGORY -->

<td>

<?php

echo htmlspecialchars(
    $item['category']
);

?>

</td>


<!-- PRICE -->

<td class="price">

₹<?php

echo number_format(
    $item['price'],
    2
);

?>

</td>


<!-- DESCRIPTION -->

<td>

<?php

echo htmlspecialchars(
    $item['description']
);

?>

</td>


<!-- ACTION -->

<td>

<div class="action-buttons">


<a
    href="admin_accessories.php?delete=<?php echo $item['id']; ?>"
    class="delete-btn"
    onclick="return confirm('Are you sure you want to delete this accessory?');"
>

    🗑️ Delete

</a>


</div>

</td>


</tr>


<?php

}

?>


</tbody>

</table>


<?php

} else {

?>


<!-- EMPTY -->

<div class="empty">

    <div class="empty-icon">
        🛍️
    </div>

    <h3>
        No Accessories Available
    </h3>

    <p>
        Add your first accessory using the form above.
    </p>

</div>


<?php

}

?>


</div>

</div>


</div>


</body>

</html>