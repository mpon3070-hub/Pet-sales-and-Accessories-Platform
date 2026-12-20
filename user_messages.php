```php
<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_name  = $_SESSION["user_name"] ?? "User";
$user_email = $_SESSION["user_email"] ?? "";

/* Database connection */
$conn = mysqli_connect("localhost", "root", "", "petshop");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

/* Security */
$user_email_safe = mysqli_real_escape_string($conn, $user_email);

/* Get messages */
$sql = "SELECT id, name, email, phone, message, admin_reply, reply_date
        FROM contact_messages
        WHERE email = '$user_email_safe'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Messages - PetWorld</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

/* NAVBAR */

.navbar {
    height: 72px;
    background: #1e3a8a;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 45px;
    color: white;
}

.logo {
    font-size: 26px;
    font-weight: bold;
}

.logo span {
    color: #93c5fd;
}

.nav-links {
    display: flex;
    gap: 24px;
    align-items: center;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 15px;
}

.nav-links a:hover {
    color: #bfdbfe;
}

.logout {
    background: #dc2626;
    padding: 10px 18px;
    border-radius: 7px;
}

/* MAIN */

.container {
    width: 90%;
    max-width: 1000px;
    margin: 35px auto;
}

/* HEADER */

.page-header {
    background: linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );

    color: white;

    padding: 30px;

    border-radius: 18px;

    margin-bottom: 25px;
}

.page-header h1 {
    margin-bottom: 8px;
}

/* MESSAGE */

.message-box {
    background: white;

    padding: 25px;

    border-radius: 16px;

    margin-bottom: 25px;

    box-shadow:
        0 5px 18px
        rgba(15, 23, 42, 0.08);

    border: 1px solid #dbeafe;
}

.message-title {
    color: #1e3a8a;

    font-size: 20px;

    font-weight: bold;

    margin-bottom: 15px;
}

.user-message {
    background: #eff6ff;

    padding: 18px;

    border-radius: 10px;

    margin-bottom: 18px;

    color: #334155;

    line-height: 1.6;
}

.reply-title {
    color: #166534;

    font-size: 18px;

    font-weight: bold;

    margin-bottom: 10px;
}

.admin-reply {
    background: #ecfdf5;

    border-left: 5px solid #16a34a;

    padding: 18px;

    border-radius: 8px;

    color: #14532d;

    line-height: 1.6;
}

.reply-date {
    margin-top: 10px;

    font-size: 13px;

    color: #64748b;
}

.no-reply {
    background: #fff7ed;

    border-left: 5px solid #f97316;

    padding: 15px;

    border-radius: 8px;

    color: #9a3412;
}

/* BACK BUTTON */

.back-btn {
    display: inline-block;

    text-decoration: none;

    background: #1e3a8a;

    color: white;

    padding: 11px 20px;

    border-radius: 8px;

    margin-bottom: 20px;
}

.back-btn:hover {
    background: #172554;
}

/* NO MESSAGE */

.no-message {
    background: white;

    padding: 30px;

    border-radius: 15px;

    text-align: center;

    color: #64748b;
}

/* MOBILE */

@media(max-width: 700px) {

    .navbar {
        padding: 0 15px;
    }

    .nav-links {
        gap: 8px;
    }

    .nav-links a {
        font-size: 12px;
    }

    .container {
        width: 92%;
    }

}

</style>

</head>

<body>


<!-- NAVBAR -->

<div class="navbar">

    <div class="logo">
        🐾 Pet<span>World</span>
    </div>

    <div class="nav-links">

        <a href="user_dashboard.php">
            Dashboard
        </a>

        <a href="pets.php">
            Pets
        </a>

        <a href="accessories.php">
            Accessories
        </a>

        <a href="cart.php">
            Cart
        </a>

        <a href="wishlist.php">
            Wishlist
        </a>

        <a href="orders.php">
            Orders
        </a>

        <a href="user_messages.php">
            💬 Messages
        </a>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>

</div>


<!-- MAIN -->

<div class="container">

    <a href="user_dashboard.php" class="back-btn">
        ← Back to Dashboard
    </a>


    <div class="page-header">

        <h1>
            💬 My Messages
        </h1>

        <p>
            View your messages and replies from the admin.
        </p>

    </div>


<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>

        <div class="message-box">

            <div class="message-title">
                📩 My Message
            </div>

            <div class="user-message">

                <?php
                echo nl2br(
                    htmlspecialchars($row['message'])
                );
                ?>

            </div>


            <?php

            if (!empty($row['admin_reply'])) {

            ?>

                <div class="reply-title">
                    👨‍💼 Admin Reply
                </div>

                <div class="admin-reply">

                    <?php
                    echo nl2br(
                        htmlspecialchars($row['admin_reply'])
                    );
                    ?>

                    <?php

                    if (!empty($row['reply_date'])) {

                    ?>

                        <div class="reply-date">

                            Reply Date:
                            <?php
                            echo htmlspecialchars(
                                $row['reply_date']
                            );
                            ?>

                        </div>

                    <?php

                    }

                    ?>

                </div>

            <?php

            } else {

            ?>

                <div class="no-reply">

                    ⏳ Admin has not replied to this message yet.

                </div>

            <?php

            }

            ?>

        </div>

<?php

    }

} else {

?>

    <div class="no-message">

        <h2>
            📭 No Messages Found
        </h2>

        <p>
            You have not sent any messages yet.
        </p>

    </div>

<?php

}

?>

</div>

</body>

</html>
```
