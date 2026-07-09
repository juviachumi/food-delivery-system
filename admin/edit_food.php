<?php
include "db.php";

$id=$_GET['id'];

$data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM menu_items WHERE id='$id'"));

if(isset($_POST['update'])){

$name=$_POST['name'];
$price=$_POST['price'];
$desc=$_POST['description'];
$image=$_POST['image'];

mysqli_query($conn,"
UPDATE menu_items SET
name='$name',
price='$price',
description='$desc',
image='$image'
WHERE id='$id'
");

header("Location: dashboard.php");
}
?>

<h2>Edit Food Item</h2>

<form method="POST">

<!-- FOOD NAME -->
<input 
name="name" 
value="<?php echo $data['name']; ?>" 
placeholder="🍔 Food Name (e.g. Chicken Burger, Pizza Margherita)"><br><br>

<!-- PRICE -->
<input 
name="price" 
value="<?php echo $data['price']; ?>" 
placeholder="💰 Price (e.g. 120, 250)"><br><br>

<!-- DESCRIPTION -->
<textarea 
name="description"
placeholder="📝 Description (e.g. Spicy grilled chicken burger with cheese)"
><?php echo $data['description']; ?></textarea><br><br>

<!-- IMAGE URL -->
<input 
name="image" 
value="<?php echo $data['image']; ?>" 
placeholder="🖼️ Image URL (paste full link only)"><br><br>

<button name="update">Update</button>

</form>