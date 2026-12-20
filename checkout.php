<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:#f4f4f4;
        }

        .container{
            width:500px;
            margin:50px auto;
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h2{
            text-align:center;
            color:#2E8B57;
            margin-bottom:20px;
        }

        label{
            font-weight:bold;
            display:block;
            margin-top:15px;
        }

        input,
        textarea{
            width:100%;
            padding:10px;
            margin-top:8px;
            border:1px solid #ccc;
            border-radius:5px;
            font-size:15px;
        }

        textarea{
            resize:none;
            height:80px;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:20px;
            background:#2E8B57;
            color:white;
            border:none;
            border-radius:5px;
            font-size:18px;
            cursor:pointer;
        }

        button:hover{
            background:#1f6d45;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:15px;
            text-decoration:none;
            color:#2E8B57;
            font-weight:bold;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>🛒 Checkout</h2>

    <form action="payment.php" method="post">

        <label>Customer Name</label>
        <input type="text" name="name" placeholder="Enter Your Name" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter Your Email" required>

        <label>Phone Number</label>
        <input type="text" name="phone" placeholder="Enter Phone Number" required>

        <label>Delivery Address</label>
        <textarea name="address" placeholder="Enter Delivery Address" required></textarea>

        <button type="submit">Place Order</button>

    </form>

    <a href="pets.php" class="back">⬅ Back to Pets</a>

</div>

</body>
</html>