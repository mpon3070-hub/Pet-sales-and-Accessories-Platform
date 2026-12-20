<?php

session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "petshop"
);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");

$success = "";
$error = "";


/* =========================
   SEND CONTACT MESSAGE
========================= */

if (isset($_POST['send_message'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);


    if ($name == "" || $email == "" || $message == "") {

        $error = "Please fill all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $sql = "INSERT INTO contact_messages
                (name, email, phone, message)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $name,
                $email,
                $phone,
                $message
            );

            if (mysqli_stmt_execute($stmt)) {

                $success = "Your message has been sent successfully!";

                $_POST = [];

            } else {

                $error = "Message not sent: " .
                         mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);

        } else {

            $error = "Database Error: " .
                     mysqli_error($conn);
        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Contact Us - Pet Shop</title>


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

    background: #f1f5f9;

    color: #172554;
}


/* =========================
   NAVBAR
========================= */

.navbar {

    background: #172554;

    padding: 18px 40px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow:
        0 4px 15px
        rgba(0,0,0,0.15);
}


.logo {

    color: white;

    font-size: 25px;

    font-weight: bold;
}


.nav-links {

    display: flex;

    gap: 12px;
}


.nav-links a {

    color: white;

    text-decoration: none;

    padding: 10px 16px;

    border-radius: 7px;

    transition: 0.3s;
}


.nav-links a:hover {

    background: #2563eb;
}


/* =========================
   CONTAINER
========================= */

.container {

    width: 92%;

    max-width: 1100px;

    margin: 45px auto;
}


/* =========================
   TITLE
========================= */

.title {

    text-align: center;

    margin-bottom: 35px;
}


.title h1 {

    font-size: 35px;

    color: #172554;

    margin-bottom: 10px;
}


.title p {

    color: #64748b;

    font-size: 16px;
}


/* =========================
   CONTACT BOX
========================= */

.contact-box {

    background: white;

    border-radius: 18px;

    padding: 35px;

    box-shadow:
        0 8px 30px
        rgba(15,23,42,0.08);

    border: 1px solid #e2e8f0;
}


/* =========================
   FORM
========================= */

.form-group {

    margin-bottom: 20px;
}


.form-group label {

    display: block;

    margin-bottom: 8px;

    font-weight: bold;

    color: #334155;
}


.form-group input,
.form-group textarea {

    width: 100%;

    padding: 13px 15px;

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

    height: 140px;

    resize: vertical;
}


/* =========================
   BUTTON
========================= */

.send-btn {

    width: 100%;

    padding: 14px;

    background: #2563eb;

    color: white;

    border: none;

    border-radius: 8px;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;
}


.send-btn:hover {

    background: #1d4ed8;

    transform: translateY(-2px);
}


/* =========================
   SUCCESS
========================= */

.success {

    background: #dcfce7;

    color: #166534;

    padding: 14px;

    border-radius: 8px;

    margin-bottom: 20px;

    border-left: 5px solid #16a34a;

    font-weight: bold;
}


/* =========================
   ERROR
========================= */

.error {

    background: #fee2e2;

    color: #991b1b;

    padding: 14px;

    border-radius: 8px;

    margin-bottom: 20px;

    border-left: 5px solid #dc2626;

    font-weight: bold;
}


/* =========================
   FOOTER
========================= */

.footer {

    background: #172554;

    color: white;

    text-align: center;

    padding: 20px;

    margin-top: 50px;
}


/* =========================
   MOBILE
========================= */

@media(max-width:700px) {

    .navbar {

        padding: 15px 20px;

        flex-direction: column;

        gap: 15px;
    }

    .nav-links {

        flex-wrap: wrap;

        justify-content: center;
    }

    .container {

        width: 94%;

        margin-top: 30px;
    }

    .contact-box {

        padding: 22px;
    }

    .title h1 {

        font-size: 28px;
    }
}

</style>

</head>


<body>


<!-- =========================
     NAVBAR
========================= -->

<div class="navbar">

    <div class="logo">
        🐾 Pet Shop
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

    </div>

</div>


<!-- =========================
     MAIN
========================= -->

<div class="container">


<div class="title">

    <h1>
        📩 Contact Us
    </h1>

    <p>
        Have a question? Send us a message.
    </p>

</div>


<div class="contact-box">


<!-- SUCCESS MESSAGE -->

<?php if ($success != "") { ?>

    <div class="success">

        ✅
        <?php echo htmlspecialchars($success); ?>

    </div>

<?php } ?>


<!-- ERROR MESSAGE -->

<?php if ($error != "") { ?>

    <div class="error">

        ❌
        <?php echo htmlspecialchars($error); ?>

    </div>

<?php } ?>


<!-- FORM -->

<form method="POST"
      action="">


<!-- NAME -->

<div class="form-group">

    <label>
        Name *
    </label>

    <input
        type="text"
        name="name"
        placeholder="Enter your name"
        value="<?php
            echo isset($_POST['name'])
                ? htmlspecialchars($_POST['name'])
                : '';
        ?>"
        required
    >

</div>


<!-- EMAIL -->

<div class="form-group">

    <label>
        Email *
    </label>

    <input
        type="email"
        name="email"
        placeholder="Enter your email"
        value="<?php
            echo isset($_POST['email'])
                ? htmlspecialchars($_POST['email'])
                : '';
        ?>"
        required
    >

</div>


<!-- PHONE -->

<div class="form-group">

    <label>
        Phone
    </label>

    <input
        type="text"
        name="phone"
        placeholder="Enter your phone number"
        value="<?php
            echo isset($_POST['phone'])
                ? htmlspecialchars($_POST['phone'])
                : '';
        ?>"
    >

</div>


<!-- MESSAGE -->

<div class="form-group">

    <label>
        Message *
    </label>

    <textarea
        name="message"
        placeholder="Write your message..."
        required
    ><?php
        echo isset($_POST['message'])
            ? htmlspecialchars($_POST['message'])
            : '';
    ?></textarea>

</div>


<!-- BUTTON -->

<button
    type="submit"
    name="send_message"
    class="send-btn"
>

    📩 Send Message

</button>


</form>


</div>

</div>


<!-- =========================
     FOOTER
========================= -->

<div class="footer">

    © 2026 Pet Shop. All Rights Reserved.

</div>


</body>

</html>