```php
<?php

session_start();

include("config.php");

$message = "";


/* =========================
   CHECK ID
========================= */

if (!isset($_GET["id"])) {

    header("Location: accessories.php");

    exit();

}

$id = intval($_GET["id"]);


/* =========================
   UPDATE ACCESSORY
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string(
        $conn,
        $_POST["name"]
    );

    $category = mysqli_real_escape_string(
        $conn,
        $_POST["category"]
    );

    $price = mysqli_real_escape_string(
        $conn,
        $_POST["price"]
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST["description"]
    );


    $sql = "UPDATE accessories SET

            name='$name',
            category='$category',
            price='$price',
            description='$description'

            WHERE id='$id'";


    if (mysqli_query($conn, $sql)) {

        $message = "Accessory updated successfully!";

    } else {

        $message = "Error: " . mysqli_error($conn);

    }

}


/* =========================
   GET ACCESSORY
========================= */

$result = mysqli_query(
    $conn,
    "SELECT * FROM accessories WHERE id='$id'"
);


if (!$result || mysqli_num_rows($result) == 0) {

    die("Accessory not found.");

}


$accessory = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Edit Accessory - Admin</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {

            margin: 0;

            font-family: Arial, sans-serif;

            background: #f4f6f8;

        }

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

        .message {

            background: #dff5df;

            color: green;

            padding: 12px;

            border-radius: 6px;

            text-align: center;

            margin-bottom: 20px;

            font-weight: bold;

        }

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

        ✏️ Edit Accessory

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
                    Accessory Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="<?php
                        echo htmlspecialchars(
                            $accessory["name"]
                        );
                    ?>"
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
                    value="<?php
                        echo htmlspecialchars(
                            $accessory["category"]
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
                            $accessory["price"]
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
                        $accessory["description"]
                    );

                ?></textarea>

            </div>


            <button
                type="submit"
                class="update-btn"
            >

                💾 Update Accessory

            </button>


        </form>


        <a
            href="accessories.php"
            class="back"
        >

            ← Back to Accessories

        </a>


    </div>


</div>


</body>

</html>
```
