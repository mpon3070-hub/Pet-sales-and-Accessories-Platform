```php
<?php

session_start();

include("config.php");

?>

<!DOCTYPE html>

<html>

<head>

    <title>Registered Users - Admin</title>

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

            width: 95%;

            max-width: 1100px;

            margin: 35px auto;

        }


        .title {

            text-align: center;

            font-size: 30px;

            font-weight: bold;

            margin-bottom: 30px;

        }


        /* TABLE BOX */

        .table-box {

            background: white;

            padding: 25px;

            border-radius: 12px;

            box-shadow: 0 3px 15px #ddd;

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

        }


        th {

            background: #333;

            color: white;

            padding: 14px;

            text-align: left;

        }


        td {

            padding: 13px;

            border-bottom: 1px solid #ddd;

        }


        tr:hover {

            background: #f7f7f7;

        }


        .empty {

            text-align: center;

            padding: 40px;

            color: #777;

            font-size: 18px;

        }


        .back {

            display: inline-block;

            margin-top: 20px;

            background: #3498db;

            color: white;

            text-decoration: none;

            padding: 11px 20px;

            border-radius: 6px;

        }


        /* USER ICON */

        .user-icon {

            font-size: 25px;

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

        👥 Registered Users

    </div>


    <div class="table-box">


        <?php


        /*
         * This code expects a table named "users".
         *
         * Expected columns:
         * id
         * name
         * email
         * phone
         */


        $result = mysqli_query(

            $conn,

            "SELECT * FROM users ORDER BY id DESC"

        );


        if (!$result) {


            echo "<div class='empty'>";

            echo "Users table not found.";

            echo "<br><br>";

            echo "Please check your database.";

            echo "</div>";


        }

        elseif (mysqli_num_rows($result) == 0) {


            echo "<div class='empty'>";

            echo "👥 No registered users found.";

            echo "</div>";


        }

        else {


        ?>


        <table>


            <tr>

                <th>
                    ID
                </th>

                <th>
                    User
                </th>

                <th>
                    Name
                </th>

                <th>
                    Email
                </th>

                <th>
                    Phone
                </th>

            </tr>


            <?php


            while ($user = mysqli_fetch_assoc($result)) {


            ?>


            <tr>


                <td>

                    <?php

                    echo htmlspecialchars(

                        $user["id"] ?? ""

                    );

                    ?>

                </td>


                <td>

                    <span class="user-icon">

                        👤

                    </span>

                </td>


                <td>

                    <?php

                    echo htmlspecialchars(

                        $user["name"] ?? "User"

                    );

                    ?>

                </td>


                <td>

                    <?php

                    echo htmlspecialchars(

                        $user["email"] ?? ""

                    );

                    ?>

                </td>


                <td>

                    <?php

                    echo htmlspecialchars(

                        $user["phone"] ?? "Not Added"

                    );

                    ?>

                </td>


            </tr>


            <?php

            }

            ?>


        </table>


        <?php

        }

        ?>


    </div>


    <a
        href="admin_dashboard.php"
        class="back"
    >

        ← Back to Dashboard

    </a>


</div>


</body>

</html>
```
