<?php
include "db.php";

$restaurants=mysqli_query($conn,"SELECT * FROM restaurants");

if(isset($_POST['submit'])){

$rid=$_POST['restaurant_id'];
$name=$_POST['name'];
$price=$_POST['price'];
$desc=$_POST['description'];
$image=$_POST['image'];

mysqli_query($conn,"
INSERT INTO menu_items
(restaurant_id,name,price,description,image,is_available)
VALUES
('$rid','$name','$price','$desc','$image',1)
");

header("Location: dashboard.php");
}
?>

<h2>Add Food</h2>

<form method="POST">

<select name="restaurant_id">
<?php while($r=mysqli_fetch_assoc($restaurants)){ ?>
<option value="<?php echo $r['id']; ?>"><?php echo $r['name']; ?></option>
<?php } ?>
</select><br>

<input name="name" placeholder="Name"><br>
<input name="price" placeholder="Price"><br>
<textarea name="description"></textarea><br>
<input name="image" placeholder="Image URL"><br>

<button name="submit">Add</button>
</form>