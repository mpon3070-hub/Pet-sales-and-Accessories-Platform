```php
<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include("config.php");

/* =========================
   DASHBOARD COUNTS
========================= */

$pet_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM pets"
);

$pet_count = mysqli_fetch_assoc($pet_query)['total'];


$accessory_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM accessories"
);

$accessory_count = mysqli_fetch_assoc(
    $accessory_query
)['total'];


$user_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users"
);

$user_count = mysqli_fetch_assoc(
    $user_query
)['total'];


$order_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM orders"
);

$order_count = mysqli_fetch_assoc(
    $order_query
)['total'];


/* =========================
   RECENT ORDERS
========================= */

$order_sql = "SELECT
                id,
                order_id,
                customer_name,
                phone,
                total_amount,
                payment_method,
                status,
                order_date
              FROM orders
              ORDER BY id DESC
              LIMIT 10";

$order_result = mysqli_query(
    $conn,
    $order_sql
);

if (!$order_result) {
    die(
        "Order Query Error: " .
        mysqli_error($conn)
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard - Pet Shop</title>


<style>

/* =========================
   RESET
========================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}


/* =========================
   BODY
========================= */

body {

    font-family: Arial, sans-serif;

    background: #f5f6fa;

    color: #333;
}


/* =========================
   SIDEBAR
========================= */

.sidebar {

    position: fixed;

    left: 0;
    top: 0;

    width: 240px;

    height: 100vh;

    background: #22223b;

    color: white;

    padding: 25px 15px;
}


.sidebar h2 {

    text-align: center;

    margin-bottom: 30px;

    font-size: 23px;
}


.sidebar a {

    display: block;

    color: white;

    text-decoration: none;

    padding: 14px 18px;

    margin-bottom: 8px;

    border-radius: 8px;

    transition: 0.3s;
}


.sidebar a:hover {

    background: #4a4e69;

    padding-left: 23px;
}


/* =========================
   MAIN
========================= */

.main {

    margin-left: 240px;

    padding: 30px;
}


/* =========================
   HEADER
========================= */

.header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 30px;
}


.header h1 {

    color: #22223b;

    font-size: 28px;
}


.admin-name {

    background: white;

    padding: 10px 18px;

    border-radius: 8px;

    box-shadow:
        0 2px 8px rgba(0,0,0,0.08);
}


/* =========================
   DASHBOARD CARDS
========================= */

.cards {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 20px;

    margin-bottom: 30px;
}


.card {

    background: white;

    padding: 25px;

    border-radius: 12px;

    text-align: center;

    box-shadow:
        0 3px 10px rgba(0,0,0,0.08);
}


.card h3 {

    color: #666;

    margin-bottom: 12px;

    font-size: 16px;
}


.card p {

    font-size: 32px;

    font-weight: bold;

    color: #22223b;
}


/* =========================
   ORDER BOX
========================= */

.order-box {

    background: white;

    padding: 25px;

    border-radius: 12px;

    margin-bottom: 30px;

    box-shadow:
        0 3px 10px rgba(0,0,0,0.08);
}


.order-box h2 {

    color: #22223b;

    margin-bottom: 20px;
}


/* =========================
   TABLE
========================= */

.table-container {

    width: 100%;

    overflow-x: auto;
}


table {

    width: 100%;

    border-collapse: collapse;

    min-width: 850px;
}


table th {

    background: #22223b;

    color: white;

    padding: 13px;

    text-align: left;
}


table td {

    padding: 13px;

    border-bottom: 1px solid #ddd;
}


table tr:hover {

    background: #f8f8f8;
}


/* =========================
   STATUS SELECT
========================= */

.status-select {

    padding: 7px 10px;

    border: 1px solid #ccc;

    border-radius: 6px;

    cursor: pointer;

    background: white;
}


/* =========================
   MOBILE
========================= */

@media(max-width: 950px) {

    .cards {

        grid-template-columns:
            repeat(2, 1fr);
    }

}


@media(max-width: 650px) {

    .sidebar {

        position: relative;

        width: 100%;

        height: auto;
    }


    .main {

        margin-left: 0;

        padding: 15px;
    }


    .cards {

        grid-template-columns: 1fr;
    }


    .header {

        display: block;
    }


    .admin-name {

        margin-top: 15px;
    }

}

</style>

</head>


<body>


<!-- =====================================
     SIDEBAR
===================================== -->

<div class="sidebar">

    <h2>🐾 Pet Shop</h2>


    <!-- DASHBOARD -->

    <a href="admin_dashboard.php">
        🏠 Dashboard
    </a>


    <!-- MANAGE PETS -->

    <a href="admin_pets.php">
        🐶 Manage Pets
    </a>


    <!-- MANAGE ACCESSORIES -->

    <a href="admin_accessories.php">
        🛍 Manage Accessories
    </a>


    <!-- MESSAGES -->

    <a href="admin_messages.php">
        📩 Messages
    </a>


    <!-- ORDERS -->

    <a href="admin_orders.php">
        📦 Orders
    </a>


    <!-- USERS -->

    <a href="admin_users.php">
        👤 Users
    </a>


    <!-- LOGOUT -->

    <a href="admin_logout.php">
        🚪 Logout
    </a>

</div>


<!-- =====================================
     MAIN CONTENT
===================================== -->

<div class="main">


    <!-- HEADER -->

    <div class="header">


        <h1>
            Admin Dashboard
        </h1>


        <div class="admin-name">

            Welcome,

            <?php

            echo isset(
                $_SESSION['admin_username']
            )
            ? htmlspecialchars(
                $_SESSION['admin_username']
            )
            : "Admin";

            ?>

        </div>


    </div>


    <!-- =================================
         DASHBOARD CARDS
    ================================== -->

    <div class="cards">


        <!-- PETS -->

        <div class="card">

            <h3>
                🐶 Total Pets
            </h3>

            <p>
                <?php
                echo $pet_count;
                ?>
            </p>

        </div>


        <!-- ACCESSORIES -->

        <div class="card">

            <h3>
                🛍 Accessories
            </h3>

            <p>
                <?php
                echo $accessory_count;
                ?>
            </p>

        </div>


        <!-- USERS -->

        <div class="card">

            <h3>
                👤 Users
            </h3>

            <p>
                <?php
                echo $user_count;
                ?>
            </p>

        </div>


        <!-- ORDERS -->

        <div class="card">

            <h3>
                📦 Orders
            </h3>

            <p>
                <?php
                echo $order_count;
                ?>
            </p>

        </div>


    </div>


    <!-- =================================
         RECENT ORDERS
    ================================== -->

    <div class="order-box">


        <h2>
            📦 Recent Orders
        </h2>


        <div class="table-container">


            <table>


                <thead>

                    <tr>

                        <th>
                            Order ID
                        </th>

                        <th>
                            Customer
                        </th>

                        <th>
                            Phone
                        </th>

                        <th>
                            Total
                        </th>

                        <th>
                            Payment
                        </th>

                        <th>
                            Date
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php

                if (
                    mysqli_num_rows(
                        $order_result
                    ) > 0
                ) {


                    while (
                        $order =
                        mysqli_fetch_assoc(
                            $order_result
                        )
                    ) {


                ?>


                    <tr>


                        <!-- ORDER ID -->

                        <td>

                            <?php

                            echo !empty(
                                $order['order_id']
                            )
                            ? htmlspecialchars(
                                $order['order_id']
                            )
                            : $order['id'];

                            ?>

                        </td>


                        <!-- CUSTOMER -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $order[
                                    'customer_name'
                                ]
                            );

                            ?>

                        </td>


                        <!-- PHONE -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $order['phone']
                            );

                            ?>

                        </td>


                        <!-- TOTAL -->

                        <td>

                            ₹<?php

                            echo number_format(
                                $order[
                                    'total_amount'
                                ],
                                2
                            );

                            ?>

                        </td>


                        <!-- PAYMENT -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $order[
                                    'payment_method'
                                ]
                            );

                            ?>

                        </td>


                        <!-- DATE -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $order[
                                    'order_date'
                                ]
                            );

                            ?>

                        </td>


                        <!-- STATUS -->

                        <td>


                            <form
                                method="POST"
                                action="update_order_status.php"
                            >


                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?php

                                    echo $order['id'];

                                    ?>"
                                >


                                <select
                                    name="status"
                                    class="status-select"
                                    onchange="
                                        this.form.submit()
                                    "
                                >


                                    <option
                                        value="Pending"

                                        <?php

                                        if (
                                            $order[
                                                'status'
                                            ]
                                            ==
                                            'Pending'
                                        ) {

                                            echo 'selected';

                                        }

                                        ?>
                                    >

                                        Pending

                                    </option>


                                    <option
                                        value="Confirmed"

                                        <?php

                                        if (
                                            $order[
                                                'status'
                                            ]
                                            ==
                                            'Confirmed'
                                        ) {

                                            echo 'selected';

                                        }

                                        ?>
                                    >

                                        Confirmed

                                    </option>


                                    <option
                                        value="Completed"

                                        <?php

                                        if (
                                            $order[
                                                'status'
                                            ]
                                            ==
                                            'Completed'
                                        ) {

                                            echo 'selected';

                                        }

                                        ?>
                                    >

                                        Completed

                                    </option>


                                    <option
                                        value="Delivered"

                                        <?php

                                        if (
                                            $order[
                                                'status'
                                            ]
                                            ==
                                            'Delivered'
                                        ) {

                                            echo 'selected';

                                        }

                                        ?>
                                    >

                                        Delivered

                                    </option>


                                    <option
                                        value="Cancelled"

                                        <?php

                                        if (
                                            $order[
                                                'status'
                                            ]
                                            ==
                                            'Cancelled'
                                        ) {

                                            echo 'selected';

                                        }

                                        ?>
                                    >

                                        Cancelled

                                    </option>


                                </select>


                            </form>


                        </td>


                    </tr>


                <?php

                    }

                } else {

                ?>


                    <tr>

                        <td
                            colspan="7"
                            style="
                                text-align:center;
                                padding:20px;
                            "
                        >

                            No orders found.

                        </td>

                    </tr>


                <?php

                }

                ?>


                </tbody>


            </table>


        </div>


    </div>


</div>


</body>

</html>
```
