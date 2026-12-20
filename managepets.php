<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Pets</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
    margin:0;
}

.container{
    width:90%;
    margin:auto;
    margin-top:30px;
}

h2{
    text-align:center;
    color:#2c3e50;
}

form{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}

input,select{
    width:100%;
    padding:10px;
    margin:8px 0;
}

button{
    background:green;
    color:white;
    border:none;
    padding:10px 20px;
    cursor:pointer;
}

button:hover{
    background:darkgreen;
}

table{
    width:100%;
    margin-top:30px;
    border-collapse:collapse;
    background:white;
}

table th{
    background:#2c3e50;
    color:white;
    padding:12px;
}

table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

.edit{
    background:orange;
    color:white;
    padding:8px 15px;
    text-decoration:none;
}

.delete{
    background:red;
    color:white;
    padding:8px 15px;
    text-decoration:none;
}

</style>

</head>
<body>

<div class="container">

<h2>Manage Pets</h2>

<form action="insert_pet.php" method="post">

<input type="text" name="pet_name" placeholder="Pet Name" required>

<input type="text" name="breed" placeholder="Breed" required>

<input type="number" name="age" placeholder="Age" required>

<select name="gender">
<option>Male</option>
<option>Female</option>
</select>

<input type="number" name="price" placeholder="Price" required>

<button type="submit">Add Pet</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Breed</th>
<th>Age</th>
<th>Gender</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php

$sql="SELECT * FROM pets";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['pet_name']; ?></td>

<td><?php echo $row['breed']; ?></td>

<td><?php echo $row['age']; ?></td>

<td><?php echo $row['gender']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td>

<a class="edit" href="edit_pet.php?id=<?php echo $row['id'];?>">Edit</a>

<a class="delete" href="delete_pet.php?id=<?php echo $row['id'];?>">Delete</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>