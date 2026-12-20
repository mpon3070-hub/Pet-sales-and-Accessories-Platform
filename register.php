```php
<?php

session_start();

include("db.php");

$message = "";
$message_type = "";

/* =========================
   REGISTER USER
========================= */

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    /* =========================
       CHECK PASSWORD
    ========================= */

    if ($password !== $confirm_password) {

        $message = "Passwords do not match!";
        $message_type = "error";

    } else {

        /* =========================
           CHECK EMAIL
        ========================= */

        $check_sql = "SELECT id FROM users WHERE email = ?";

        $check_stmt = mysqli_prepare($conn, $check_sql);

        if (!$check_stmt) {
            die("Check Email SQL Error: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $check_stmt,
            "s",
            $email
        );

        mysqli_stmt_execute($check_stmt);

        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "Email already registered!";
            $message_type = "error";

        } else {

            /* =========================
               PASSWORD HASH
            ========================= */

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            /* =========================
               INSERT USER
            ========================= */

            $insert_sql = "
                INSERT INTO users
                (name, email, password)
                VALUES (?, ?, ?)
            ";

            $insert_stmt = mysqli_prepare(
                $conn,
                $insert_sql
            );

            if (!$insert_stmt) {

                die(
                    "Registration SQL Error: "
                    . mysqli_error($conn)
                );
            }

            mysqli_stmt_bind_param(
                $insert_stmt,
                "sss",
                $name,
                $email,
                $hashed_password
            );

            if (mysqli_stmt_execute($insert_stmt)) {

                mysqli_stmt_close($insert_stmt);
                mysqli_stmt_close($check_stmt);

                /* Register success
                   Go to Login page
                */

                header(
                    "Location: login.php?registered=1"
                );

                exit();

            } else {

                $message =
                    "Registration failed: "
                    . mysqli_stmt_error($insert_stmt);

                $message_type = "error";
            }

            mysqli_stmt_close($insert_stmt);
        }

        mysqli_stmt_close($check_stmt);
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Register - PetCare</title>

<link rel="stylesheet"
      href="style.css">

<style>

body {
    background: #fff5eb;
}

.register-container {

    width: 100%;
    min-height: 90vh;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 40px 20px;
}

.register-box {

    width: 430px;

    background: white;

    padding: 35px;

    border-radius: 18px;

    box-shadow:
        0 8px 30px rgba(0,0,0,0.12);
}

.register-logo {

    text-align: center;

    font-size: 40px;

    margin-bottom: 10px;
}

.register-box h1 {

    text-align: center;

    margin-bottom: 8px;

    color: #333;
}

.register-subtitle {

    text-align: center;

    color: #777;

    margin-bottom: 25px;
}

.form-group {

    margin-bottom: 18px;
}

.form-group label {

    display: block;

    margin-bottom: 7px;

    font-weight: bold;

    color: #444;
}

.form-group input {

    width: 100%;

    padding: 13px;

    border: 1px solid #ddd;

    border-radius: 8px;

    font-size: 15px;

    outline: none;

    box-sizing: border-box;
}

.form-group input:focus {

    border-color: #e67e22;
}

.register-btn {

    width: 100%;

    padding: 14px;

    border: none;

    border-radius: 8px;

    background: #e67e22;

    color: white;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;
}

.register-btn:hover {

    background: #cf6415;
}

.message {

    padding: 12px;

    margin-bottom: 18px;

    text-align: center;

    border-radius: 7px;
}

.error {

    background: #ffe5e5;

    color: #d63031;
}

.login-link {

    text-align: center;

    margin-top: 20px;

    color: #666;
}

.login-link a {

    color: #e67e22;

    text-decoration: none;

    font-weight: bold;
}

</style>

</head>

<body>

<div class="register-container">

<div class="register-box">

<div class="register-logo">
    🐾
</div>

<h1>
    Create Account
</h1>

<p class="register-subtitle">
    Register to buy pets and accessories
</p>

<?php if ($message != "") { ?>

<div class="message <?php echo $message_type; ?>">

<?php
echo htmlspecialchars($message);
?>

</div>

<?php } ?>


<form method="POST">

<!-- NAME -->

<div class="form-group">

<label>
    Full Name
</label>

<input
    type="text"
    name="name"
    placeholder="Enter your full name"
    required>

</div>


<!-- EMAIL -->

<div class="form-group">

<label>
    Email Address
</label>

<input
    type="email"
    name="email"
    placeholder="Enter your email"
    required>

</div>


<!-- PASSWORD -->

<div class="form-group">

<label>
    Password
</label>

<input
    type="password"
    name="password"
    placeholder="Create password"
    required>

</div>


<!-- CONFIRM PASSWORD -->

<div class="form-group">

<label>
    Confirm Password
</label>

<input
    type="password"
    name="confirm_password"
    placeholder="Confirm password"
    required>

</div>


<!-- REGISTER -->

<button
    type="submit"
    name="register"
    class="register-btn">

    Create Account

</button>

</form>


<div class="login-link">

Already have an account?

<a href="login.php">
    Login
</a>

</div>

</div>

</div>

</body>

</html>

<?php

session_start();

include("db.php");

$message = "";
$message_type = "";

/* =========================
   REGISTER SUCCESS MESSAGE
========================= */

if (isset($_GET['registered'])) {

    $message = "Registration successful! Please login.";
    $message_type = "success";
}


/* =========================
   LOGIN
========================= */

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT id, name, email, password
            FROM users
            WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {

        die("Login SQL Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $email
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            header("Location: index.php");
            exit();

        } else {

            $message = "Invalid password!";
            $message_type = "error";
        }

    } else {

        $message = "Email not registered!";
        $message_type = "error";
    }

    mysqli_stmt_close($stmt);
}

?>
