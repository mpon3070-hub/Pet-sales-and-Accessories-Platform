```php
<?php

session_start();

include("config.php");

$message = "";


/* =========================
   GET PET ID
========================= */

if (!isset($_GET["id"])) {

    header("Location: pets.php");
    exit();

}

$id = intval($_GET["id"]);


/* =========================
   UPDATE PET
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string(
        $conn,
        $_POST["name"]
    );

    $breed = mysqli_real_escape_string(
        $conn,
        $_POST["breed"]
    );

    $age = mysqli_real_escape_string(
        $conn,
        $_POST["age"]
    );

    $price = mysqli_real_escape_string(
        $conn,
        $_POST["price"]
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST["description"]
    );


    $sql = "UPDATE pets SET

            name='$name',
            breed='$breed',
            age='$age',
            price='$price',
            description='$description'

            WHERE id='$id'";


    if (mysqli_query($conn, $sql)) {

        $message = "Pet updated successfully!";

    } else {

        $message = "Error: " . mysqli_error($conn);

    }

}


/* =========================
   GET PET DETAILS
========================= */

$result = mysqli_query(
    $conn,
    "SELECT * FROM pets WHERE id='$id'"
);


if (!$result || mysqli_num_rows($result) == 0) {

    die("Pet not found.");

}


$pet = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Edit Pet - Admin</title>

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

            padding: 20px 35px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .header h1 {

            margin: 0;

        }


        .dashboard-btn {

            background: #3498db;

            color: white;

            text-decoration: none;

            padding: 10px 18px;

            border-radius: 6px;

        }


        /* CONTAINER */

        .container {

            width: 90%;

            max-width: 700px;

            margin: 40px auto;

        }


        .title {

            text-align: center;

            font-size: 30px;

            font-weight: bold;

            margin-bottom: 25px;

        }


        /* FORM */

        .form-box {

            background: white;

            padding: 35px;

            border-radius: 12px;

            box-shadow: 0 3px 15px #ddd;

        }


        .form-group {

            margin-bottom: 18px;

        }


        label {

            display: block;

            font-weight: bold;

            margin-bottom: 7px;

        }


        input,
        textarea {

            width: 100%;

            padding: 12px;

            border: 1px solid #ccc;

            border-radius: 6px;

            font-size: 15px;

        }


        textarea {

            height: 120px;

            resize: none;

        }


        /* BUTTON */

        .update-btn {

            width: 100%;

            padding: 13px;

            background: #3498db;

            color: white;

            border: none;

            border-radius: 7px;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

        }


        .update-btn:hover {

            background: #217dbb;

        }


        /* MESSAGE */

        .message {

            background: #dff5df;

            color: green;

            padding: 12px;

            border-radius: 6px;

            text-align: center;

            margin-bottom: 20px;

            font-weight: bold;

        }


        /* BACK */

        .back {

            display: block;

            text-align: center;

            margin-top: 20px;

            color: #3498db;

            text-decoration: none;

        }

    </style>

</head>


<body>


<!-- HEADER -->

<div class="header">

    <h1>

        🐾 Pet Shop Admin

    </h1>


    <a
        href="admin_dashboard.php"
        class="dashboard-btn"
    >

        🏠 Dashboard

    </a>

</div>


<!-- MAIN -->

<div class="container">


    <div class="title">

        ✏️ Edit Pet

    </div>


    <?php if ($message != "") { ?>

        <div class="message">

            <?php

            echo htmlspecialchars($message);

            ?>

        </div>

    <?php } ?>


    <div class="form-box">


        <form
            method="POST"
            action=""
        >


            <!-- NAME -->

            <div class="form-group">

                <label>
                    Pet Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="<?php
                        echo htmlspecialchars(
                            $pet["name"]
                        );
                    ?>"
                    required
                >

            </div>


            <!-- BREED -->

            <div class="form-group">

                <label>
                    Breed
                </label>

                <input
                    type="text"
                    name="breed"
                    value="<?php
                        echo htmlspecialchars(
                            $pet["breed"]
                        );
                    ?>"
                    required
                >

            </div>


            <!-- AGE -->

            <div class="form-group">

                <label>
                    Age
                </label>

                <input
                    type="text"
                    name="age"
                    value="<?php
                        echo htmlspecialchars(
                            $pet["age"]
                        );
                    ?>"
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
                    value="<?php
                        echo htmlspecialchars(
                            $pet["price"]
                        );
                    ?>"
                    min="0"
                    required
                >

            </div>


            <!-- DESCRIPTION -->

            <div class="form-group">

                <label>
                    Description
                </label>

                <textarea
                    name="description"
                    required
                ><?php

                    echo htmlspecialchars(
                        $pet["description"]
                    );

                ?></textarea>

            </div>


            <button
                type="submit"
                class="update-btn"
            >

                💾 Update Pet

            </button>


        </form>


        <a
            href="pets.php"
            class="back"
        >

            ← Back to Pets

        </a>


    </div>


</div>


</body>

</html>
```
