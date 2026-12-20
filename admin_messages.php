```php
<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include("config.php");

/* =========================
   ADMIN REPLY
========================= */

if (isset($_POST['send_reply'])) {

    $message_id = (int)$_POST['message_id'];
    $admin_reply = trim($_POST['admin_reply']);

    if ($admin_reply != "") {

        $admin_reply = mysqli_real_escape_string($conn, $admin_reply);

        $sql = "UPDATE contact_messages
                SET admin_reply = '$admin_reply',
                    reply_date = NOW()
                WHERE id = '$message_id'";

        if (mysqli_query($conn, $sql)) {

            header("Location: admin_messages.php");
            exit();

        } else {

            die("Reply Error: " . mysqli_error($conn));
        }
    }
}


/* =========================
   GET USER MESSAGES
========================= */

$sql = "SELECT id, name, email, phone, message,
               admin_reply, reply_date
        FROM contact_messages
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Message Query Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>User Messages</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f5f6fa;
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
}

.sidebar a {

    display: block;

    color: white;

    text-decoration: none;

    padding: 14px 18px;

    margin-bottom: 8px;

    border-radius: 8px;
}

.sidebar a:hover {

    background: #4a4e69;
}


/* =========================
   MAIN
========================= */

.main {

    margin-left: 240px;

    padding: 30px;
}

.header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 30px;
}

.header h1 {

    color: #22223b;
}

.admin-name {

    background: white;

    padding: 10px 18px;

    border-radius: 8px;

    box-shadow:
        0 2px 8px rgba(0,0,0,0.08);
}


/* =========================
   MESSAGE BOX
========================= */

.message-box {

    background: white;

    padding: 25px;

    border-radius: 12px;

    margin-bottom: 25px;

    box-shadow:
        0 3px 10px rgba(0,0,0,0.08);
}

.message-box h2 {

    color: #22223b;

    margin-bottom: 20px;
}


/* =========================
   MESSAGE CARD
========================= */

.message-card {

    border: 1px solid #ddd;

    border-radius: 10px;

    padding: 20px;

    margin-bottom: 20px;

    background: #fafafa;
}

.message-header {

    display: flex;

    justify-content: space-between;

    margin-bottom: 15px;
}

.message-header strong {

    font-size: 18px;

    color: #22223b;
}

.message-info {

    color: #555;

    margin-bottom: 15px;

    line-height: 1.7;
}

.user-message {

    background: white;

    border-left: 4px solid #4a4e69;

    padding: 15px;

    margin-bottom: 15px;

    border-radius: 5px;
}

.user-message b {

    display: block;

    margin-bottom: 8px;

    color: #22223b;
}


/* =========================
   REPLY
========================= */

.reply-box {

    background: #eef7ee;

    border-left: 4px solid #28a745;

    padding: 15px;

    margin-bottom: 15px;

    border-radius: 5px;
}

.reply-box b {

    color: #198754;

    display: block;

    margin-bottom: 8px;
}

.reply-date {

    font-size: 12px;

    color: #777;

    margin-top: 8px;
}


/* =========================
   TEXTAREA
========================= */

textarea {

    width: 100%;

    min-height: 100px;

    padding: 12px;

    border: 1px solid #ccc;

    border-radius: 7px;

    resize: vertical;

    font-family: Arial;

    font-size: 14px;
}

textarea:focus {

    outline: none;

    border-color: #4a4e69;
}


/* =========================
   BUTTON
========================= */

.reply-btn {

    margin-top: 10px;

    padding: 10px 20px;

    background: #22223b;

    color: white;

    border: none;

    border-radius: 7px;

    cursor: pointer;

    font-size: 14px;
}

.reply-btn:hover {

    background: #4a4e69;
}


/* =========================
   MOBILE
========================= */

@media(max-width: 700px) {

    .sidebar {

        position: relative;

        width: 100%;

        height: auto;
    }

    .main {

        margin-left: 0;

        padding: 15px;
    }

    .header {

        display: block;
    }

    .admin-name {

        margin-top: 10px;
    }

}

</style>

</head>

<body>


<!-- =========================
     SIDEBAR
========================= -->

<div class="sidebar">

    <h2>🐾 Pet Shop</h2>

    <a href="admin_dashboard.php">
        🏠 Dashboard
    </a>

    <a href="admin_pets.php">
        🐶 Pets
    </a>

    <a href="admin_accessories.php">
        🛍 Accessories
    </a>

    <a href="admin_orders.php">
        📦 Orders
    </a>

    <a href="admin_users.php">
        👤 Users
    </a>

    <a href="admin_messages.php">
        📩 Messages
    </a>

    <a href="admin_logout.php">
        🚪 Logout
    </a>

</div>


<!-- =========================
     MAIN
========================= -->

<div class="main">


    <div class="header">

        <h1>📩 User Messages</h1>

        <div class="admin-name">

            Welcome,

            <?php

            echo isset($_SESSION['admin_username'])
                ? htmlspecialchars(
                    $_SESSION['admin_username']
                )
                : "Admin";

            ?>

        </div>

    </div>


    <div class="message-box">

        <h2>Messages from Users</h2>


        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

        ?>

        <div class="message-card">


            <!-- USER DETAILS -->

            <div class="message-header">

                <strong>
                    👤
                    <?php
                    echo htmlspecialchars(
                        $row['name']
                    );
                    ?>
                </strong>

                <span>
                    #<?php echo $row['id']; ?>
                </span>

            </div>


            <div class="message-info">

                📧
                <?php
                echo htmlspecialchars(
                    $row['email']
                );
                ?>

                <br>

                📱
                <?php
                echo htmlspecialchars(
                    $row['phone']
                );
                ?>

            </div>


            <!-- USER MESSAGE -->

            <div class="user-message">

                <b>💬 User Message</b>

                <?php

                echo nl2br(
                    htmlspecialchars(
                        $row['message']
                    )
                );

                ?>

            </div>


            <!-- EXISTING REPLY -->

            <?php

            if (!empty($row['admin_reply'])) {

            ?>

                <div class="reply-box">

                    <b>👨‍💼 Admin Reply</b>

                    <?php

                    echo nl2br(
                        htmlspecialchars(
                            $row['admin_reply']
                        )
                    );

                    ?>

                    <?php

                    if (!empty($row['reply_date'])) {

                    ?>

                        <div class="reply-date">

                            Replied on:
                            <?php
                            echo htmlspecialchars(
                                $row['reply_date']
                            );
                            ?>

                        </div>

                    <?php } ?>

                </div>

            <?php

            }

            ?>


            <!-- REPLY FORM -->

            <form
                method="POST"
                action="admin_messages.php"
            >

                <input
                    type="hidden"
                    name="message_id"
                    value="<?php
                    echo $row['id'];
                    ?>"
                >


                <textarea
                    name="admin_reply"
                    placeholder="Type your reply here..."
                    required
                ><?php

                if (!empty($row['admin_reply'])) {

                    echo htmlspecialchars(
                        $row['admin_reply']
                    );

                }

                ?></textarea>


                <button
                    type="submit"
                    name="send_reply"
                    class="reply-btn"
                >

                    <?php

                    if (!empty($row['admin_reply'])) {

                        echo "Update Reply";

                    } else {

                        echo "Send Reply";

                    }

                    ?>

                </button>

            </form>


        </div>


        <?php

            }

        } else {

        ?>

            <p style="text-align:center;">
                No messages found.
            </p>

        <?php } ?>


    </div>

</div>


</body>

</html>
```
