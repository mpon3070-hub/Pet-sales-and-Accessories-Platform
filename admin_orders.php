<?php

session_start();

include("config.php");

?>

<!DOCTYPE html>

<html>

<head>

    <title>Admin Orders - Pet Shop</title>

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


        /* ================= CONTAINER ================= */

        .container {

            width: 95%;

            max-width: 1200px;

            margin: 35px auto;

        }


        .title {

            text-align: center;

            font-size: 30px;

            font-weight: bold;

            margin-bottom: 30px;

        }


        /* ================= TABLE ================= */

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


        .status {

            background: #dff5df;

            color: green;

            padding: 6px 12px;

            border-radius: 15px;

            font-weight: bold;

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

        📦 Customer Orders

    </div>


    <div class="table-box">


        <?php

        /*
         * Change "orders" and column names
         * if your database table is different.
         */

        $result = mysqli_query(
            $conn,
            "SELECT * FROM orders ORDER BY id DESC"
        );


        if (!$result) {

            echo "<div class='empty'>";

            echo "Orders table not found.";

            echo "<br><br>";

            echo "Please create an orders table.";

            echo "</div>";

        }

        elseif (mysqli_num_rows($result) == 0) {

            echo "<div class='empty'>";

            echo "📦 No orders found.";

            echo "</div>";

        }

        else {

        ?>


        <table>

            <tr>

                <th>
                    Order ID
                </th>

                <th>
                    Customer
                </th>

                <th>
                    Product
                </th>

                <th>
                    Amount
                </th>

                <th>
                    Payment
                </th>

                <th>
                    Status
                </th>

                <th>
                    Date
                </th>

            </tr>


            <?php

            while ($order = mysqli_fetch_assoc($result)) {

            ?>


            <tr>

                <td>

                    <?php

                    echo htmlspecialchars(
                        $order["id"] ?? ""
                    );

                    ?>

                </td>


                <td>

                    <?php

                    echo htmlspecialchars(
                        $order["customer_name"]
                        ?? "Customer"
                    );

                    ?>

                </td>


                <td>

                    <?php

                    echo htmlspecialchars(
                        $order["product_name"]
                        ?? "Pet / Accessory"
                    );

                    ?>

                </td>


                <td>

                    ₹<?php

                    echo htmlspecialchars(
                        $order["total"]
                        ?? "0"
                    );

                    ?>

                </td>


                <td>

                    <?php

                    echo htmlspecialchars(
                        $order["payment_method"]
                        ?? "N/A"
                    );

                    ?>

                </td>


                <td>

                    <span class="status">

                        <?php

                        echo htmlspecialchars(
                            $order["status"]
                            ?? "Placed"
                        );

                        ?>

                    </span>

                </td>


                <td>

                    <?php

                    echo htmlspecialchars(
                        $order["created_at"]
                        ?? "-"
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
