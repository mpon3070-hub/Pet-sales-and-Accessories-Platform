<?php

session_start();

if (!isset($_SESSION["admin_logged_in"])) {

    header("Location: admin_login.php");
    exit();

}

include("config.php");

?>

<!DOCTYPE html>

<html>

<head>

    <title>Contact Messages - Admin</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-image: url("images/pet4.jpg");
        }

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

        .dashboard {
            background: #3498db;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .container {
            width: 95%;
            max-width: 1200px;
            margin: 35px auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .box {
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

    </style>

</head>

<body>


<div class="header">

    <h1>
        🐾 Pet Shop Admin
    </h1>

    <a
        href="admin_dashboard.php"
        class="dashboard"
    >
        🏠 Dashboard
    </a>

</div>


<div class="container">

    <h2>
        📩 Contact Messages
    </h2>


    <div class="box">

        <?php

        $result = mysqli_query(
            $conn,
            "SELECT * FROM contact_messages
             ORDER BY id DESC"
        );


        if (!$result) {

            echo "<div class='empty'>";
            echo "Unable to load messages.";
            echo "</div>";

        }

        elseif (mysqli_num_rows($result) == 0) {

            echo "<div class='empty'>";
            echo "📩 No messages found.";
            echo "</div>";

        }

        else {

        ?>

        <table>

            <tr>

                <th>ID</th>

                <th>Name</th>

                <th>Email</th>

                <th>Message</th>

                <th>Date</th>

            </tr>


            <?php

            while ($row = mysqli_fetch_assoc($result)) {

            ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($row["id"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row["name"]); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row["email"]); ?>
                </td>

                <td>
                    <?php echo nl2br(htmlspecialchars($row["message"])); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row["created_at"]); ?>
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


    <a href="admin_dashboard.php" class="back"> ← Back to Dashboard </a>

</div>

</body>

</html>