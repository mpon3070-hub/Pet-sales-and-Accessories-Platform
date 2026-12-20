<?php

session_start();

/* =========================
   DATABASE CONNECTION
========================= */

$conn = new mysqli("localhost", "root", "", "petshop");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


/* =========================
   ADD PET
========================= */

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pet_name = trim($_POST["pet_name"] ?? "");
    $breed = trim($_POST["breed"] ?? "");
    $age = trim($_POST["age"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $description = trim($_POST["description"] ?? "");


    if (
        $pet_name == "" ||
        $breed == "" ||
        $age == "" ||
        $price == ""
    ) {

        $error = "Please fill all required fields.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO pets
            (pet_name, breed, age, price, description)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssds",
            $pet_name,
            $breed,
            $age,
            $price,
            $description
        );


        if ($stmt->execute()) {

            $success = "Pet added successfully!";

        } else {

            $error = "Pet could not be added.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Add New Pet</title>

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

.back-btn {

    background: #3498db;

    color: white;

    text-decoration: none;

    padding: 10px 18px;

    border-radius: 6px;
}


/* CONTAINER */

.container {

    width: 90%;

    max-width: 650px;

    margin: 50px auto;
}


/* FORM */

.form-box {

    background: white;

    padding: 30px;

    border-radius: 15px;

    box-shadow: 0 4px 15px #ddd;
}


.form-box h2 {

    text-align: center;

    color: green;

    margin-top: 0;

    margin-bottom: 25px;
}


.form-group {

    margin-bottom: 18px;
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

    border: 1px solid #ccc;

    border-radius: 7px;

    font-size: 15px;
}


.form-group textarea {

    height: 120px;

    resize: none;
}


/* BUTTON */

.add-btn {

    width: 100%;

    padding: 14px;

    background: green;

    color: white;

    border: none;

    border-radius: 7px;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;
}


.add-btn:hover {

    background: darkgreen;
}


/* MESSAGE */

.success {

    background: #dff5df;

    color: green;

    padding: 12px;

    border-radius: 7px;

    text-align: center;

    margin-bottom: 20px;

    font-weight: bold;
}


.error {

    background: #ffe1e1;

    color: red;

    padding: 12px;

    border-radius: 7px;

    text-align: center;

    margin-bottom: 20px;

    font-weight: bold;
}

</style>

</head>


<body>


<div class="header">

<h1>
🐾 Pet Shop Admin
</h1>

<a
href="admin_dashboard.php"
class="back-btn"
>

🏠 Dashboard

</a>

</div>


<div class="container">


<div class="form-box">

<h2>
🐶 Add New Pet
</h2>


<?php if ($success != "") { ?>

<div class="success">

<?php echo $success; ?>

</div>

<?php } ?>


<?php if ($error != "") { ?>

<div class="error">

<?php echo $error; ?>

</div>

<?php } ?>


<form method="POST">


<div class="form-group">

<label>
Pet Name
</label>

<input
type="text"
name="pet_name"
placeholder="Example: Golden Retriever"
required
>

</div>


<div class="form-group">

<label>
Breed
</label>

<input
type="text"
name="breed"
placeholder="Example: Golden Retriever"
required
>

</div>


<div class="form-group">

<label>
Age
</label>

<input
type="text"
name="age"
placeholder="Example: 2 Years"
required
>

</div>


<div class="form-group">

<label>
Price
</label>

<input
type="number"
name="price"
placeholder="Example: 25000"
step="0.01"
min="0"
required
>

</div>


<div class="form-group">

<label>
Description
</label>

<textarea
name="description"
placeholder="Enter pet description..."
></textarea>

</div>


<button
type="submit"
class="add-btn"
>

➕ Add Pet

</button>


</form>

</div>

</div>

</body>

</html>