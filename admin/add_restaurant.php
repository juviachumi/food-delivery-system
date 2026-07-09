<?php
session_start();
include "db.php";

if(isset($_POST['submit'])){

$name = $_POST['name'];
$location = $_POST['location'];
$image = $_POST['image'];
$desc = $_POST['description'];
$rating = $_POST['rating'];
$time = $_POST['delivery_time'];

mysqli_query($conn,"
INSERT INTO restaurants
(name,location,image,description,rating,delivery_time)
VALUES
('$name','$location','$image','$desc','$rating','$time')
");

header("Location: dashboard.php");
}
?>

<form method="POST">
<h2>Add Restaurant</h2>

<input name="name" placeholder="Name"><br>
<input name="location" placeholder="Location"><br>
<input name="image" placeholder="Image URL"><br>
<input name="rating" placeholder="Rating"><br>
<input name="delivery_time" placeholder="Delivery Time"><br>
<textarea name="description" placeholder="Description"></textarea><br>

<button name="submit">Add</button>
</form>