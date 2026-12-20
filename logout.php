<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>

    <style>
        body{
            margin:0;
            font-family:Arial,sans-serif;
            background:#f4f4f4;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .logout-box{
            width:400px;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px gray;
            text-align:center;
        }

        h1{
            color:#2E8B57;
        }

        p{
            font-size:18px;
            color:#555;
        }

        .btn{
            display:inline-block;
            margin-top:20px;
            padding:12px 25px;
            background:#2E8B57;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }

        .btn:hover{
            background:#1f6d45;
        }
    </style>

</head>

<body>

<div class="logout-box">

    <h1>👋 Logged Out Successfully</h1>

    <p>Thank you for visiting the Pet Sales & Accessories Platform.</p>

    <a href="login.php" class="btn">Login Again</a>

</div>

</body>
</html>