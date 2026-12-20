
<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($username === "admin" && $password === "admin123") {

        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_username"] = "admin";

        header("Location: admin_dashboard.php");
        exit();

    } else {

        $error = "Invalid Username or Password";

    }
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Admin Login</title>

    <style>

        body {
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url("images/pet7.jpg");
            
            
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: #333;
        }

        .login-box {
            background: white;
            padding: 35px;
            width: 350px;
            box-shadow: 0 5px 20px #ccc;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }

    </style>

</head>

<body>

<div class="login-box">

    <h2>🔐 Admin Login</h2>

    <?php

    if (isset($error)) {

        echo "<div class='error'>$error</div>";

    }

    ?>

    <form method="POST" action="">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit">

            Login

        </button>

    </form>

    <p style="text-align:center;">

        Username: <b>admin</b><br>

        Password: <b>admin123</b>

    </p>

</div>

</body>

</html>

