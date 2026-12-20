<?php

$conn = new mysqli("localhost", "root", "", "petshop");

if ($conn->connect_error) {
    die("Database connection failed");
}

$result = $conn->query(
    "SELECT * FROM contact_messages ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Contact Messages</title>

<style>

body {
    font-family: Arial;
    background: #f5f5f5;
    padding: 30px;
}

h1 {
    text-align: center;
    color: #e75491;
}

table {
    width: 100%;
    background: white;
    border-collapse: collapse;
    margin-top: 25px;
}

th, td {
    padding: 15px;
    border: 1px solid #ddd;
    text-align: left;
}

th {
    background: #e75491;
    color: white;
}

tr:hover {
    background: #fff0f6;
}

</style>

</head>

<body>

<h1>📩 Contact Messages</h1>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Message</th>
</tr>

<?php

while ($row = $result->fetch_assoc()) {

?>

<tr>

<td>
    <?php echo $row['id']; ?>
</td>

<td>
    <?php echo htmlspecialchars($row['name']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['email']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['phone']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['message']); ?>
</td>

</tr>

<?php

}

?>

</table>

</body>

</html>