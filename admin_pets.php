<?php

session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include("config.php");

$message = "";


/* =========================
   DELETE PET
========================= */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $sql = "DELETE FROM pets WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        $message = "Pet deleted successfully!";
    } else {
        $message = "Delete Error: " . mysqli_error($conn);
    }
}


/* =========================
   ADD PET
========================= */

if (isset($_POST['add_pet'])) {

    $pet_name = trim($_POST['pet_name']);
    $breed = trim($_POST['breed']);
    $age = trim($_POST['age']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);

    $sql = "INSERT INTO pets
            (pet_name, breed, age, price, description)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "sssds",
            $pet_name,
            $breed,
            $age,
            $price,
            $description
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Pet added successfully!";
        } else {
            $message = "Insert Error: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);

    } else {

        $message = "SQL Error: " . mysqli_error($conn);
    }
}


/* =========================
   GET PETS
========================= */

$pets = mysqli_query(
    $conn,
    "SELECT id, pet_name, breed, age, price, description
     FROM pets
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Manage Pets - Admin</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #172554;
}


/* HEADER */

.header {
    background: #172554;
    color: white;
    padding: 20px 30px;
}

.header h1 {
    margin: 0;
}

.header a {
    color: white;
    text-decoration: none;
}


/* CONTAINER */

.container {
    width: 95%;
    max-width: 1200px;
    margin: 30px auto;
}


/* MESSAGE */

.message {
    background: #dcfce7;
    color: #166534;
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 20px;
}


/* CARD */

.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.07);
    margin-bottom: 25px;
}

.card h2 {
    margin-top: 0;
}


/* FORM */

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-group {
    margin-bottom: 5px;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 7px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 15px;
}

.form-group textarea {
    height: 90px;
    resize: vertical;
}

.full {
    grid-column: 1 / -1;
}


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
}

.add-btn:hover {
    background: #1d4ed8;
}


/* TABLE */

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}

th {
    background: #eff6ff;
    padding: 14px;
    text-align: left;
}

td {
    padding: 14px;
    border-bottom: 1px solid #e2e8f0;
}

tr:hover {
    background: #f8fafc;
}


/* DELETE */

.delete-btn {
    background: #dc2626;
    color: white;
    padding: 8px 12px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
}

.delete-btn:hover {
    background: #b91c1c;
}


/* BACK */

.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    background: #334155;
    color: white;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
}


/* MOBILE */

@media(max-width:700px) {

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }

}

</style>

</head>


<body>


<div class="header">

<h1>🐾 Manage Pets</h1>

</div>


<div class="container">


<a href="admin_dashboard.php" class="back-btn">
← Back to Dashboard
</a>


<?php if ($message != "") { ?>

<div class="message">

<?php echo htmlspecialchars($message); ?>

</div>

<?php } ?>


<!-- ADD PET -->

<div class="card">

<h2>➕ Add New Pet</h2>

<form method="POST">

<div class="form-grid">


<div class="form-group">

<label>Pet Name</label>

<input
    type="text"
    name="pet_name"
    placeholder="Enter pet name"
    required
>

</div>


<div class="form-group">

<label>Breed</label>

<input
    type="text"
    name="breed"
    placeholder="Enter breed"
    required
>

</div>


<div class="form-group">

<label>Age</label>

<input
    type="text"
    name="age"
    placeholder="Example: 2 Years"
    required
>

</div>


<div class="form-group">

<label>Price</label>

<input
    type="number"
    name="price"
    placeholder="Enter price"
    step="0.01"
    required
>

</div>


<div class="form-group full">

<label>Description</label>

<textarea
    name="description"
    placeholder="Enter pet description"
></textarea>

</div>


</div>


<button
    type="submit"
    name="add_pet"
    class="add-btn"
>
    Add Pet
</button>


</form>

</div>


<!-- PET LIST -->

<div class="card">

<h2>🐶 Pet List</h2>


<div class="table-container">

<?php

if ($pets && mysqli_num_rows($pets) > 0) {

?>

<table>

<thead>

<tr>

<th>ID</th>

<th>Pet Name</th>

<th>Breed</th>

<th>Age</th>

<th>Price</th>

<th>Description</th>

<th>Action</th>

</tr>

</thead>


<tbody>

<?php

while ($pet = mysqli_fetch_assoc($pets)) {

?>

<tr>

<td>
<?php echo $pet['id']; ?>
</td>

<td>
<strong>
<?php echo htmlspecialchars($pet['pet_name']); ?>
</strong>
</td>

<td>
<?php echo htmlspecialchars($pet['breed']); ?>
</td>

<td>
<?php echo htmlspecialchars($pet['age']); ?>
</td>

<td>
₹<?php echo number_format($pet['price'], 2); ?>
</td>

<td>
<?php echo htmlspecialchars($pet['description']); ?>
</td>

<td>

<a
    href="admin_pets.php?delete=<?php echo $pet['id']; ?>"
    class="delete-btn"
    onclick="return confirm('Are you sure you want to delete this pet?');"
>
    Delete
</a>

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

<p style="text-align:center;color:#64748b;padding:30px;">

No pets available.

</p>

<?php

}

?>

</div>

</div>


</div>

</body>

</html>