<?php
include "db.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM restaurants WHERE id='$id'"));

if(isset($_POST['update'])){

$name=$_POST['name'];
$location=$_POST['location'];
$image=$_POST['image'];
$desc=$_POST['description'];
$rating=$_POST['rating'];
$time=$_POST['delivery_time'];

mysqli_query($conn,"
UPDATE restaurants SET
name='$name',
location='$location',
image='$image',
description='$desc',
rating='$rating',
delivery_time='$time'
WHERE id='$id'
");

header("Location: dashboard.php");
}
?>

<h2>Edit Restaurant</h2>

<form method="POST">

<!-- NAME -->
<input 
name="name" 
value="<?php echo $data['name']; ?>" 
placeholder="🏪 Restaurant Name (e.g. Domino's, Cafe 99)"><br><br>

<!-- LOCATION -->
<input 
name="location" 
value="<?php echo $data['location']; ?>" 
placeholder="📍 Location / Address (e.g. Dimapur, Near Town Area)"><br><br>

<!-- IMAGE URL -->
<input 
name="image" 
value="<?php echo $data['image']; ?>" 
placeholder="🖼️ Image URL (paste full link only)"><br><br>

<!-- RATING -->
<input 
name="rating" 
value="<?php echo $data['rating']; ?>" 
placeholder="⭐ Rating (e.g. 4.5)"><br><br>

<!-- DELIVERY TIME -->
<input 
name="delivery_time" 
value="<?php echo $data['delivery_time']; ?>" 
placeholder="⏱️ Delivery Time (e.g. 30-40 min)"><br><br>

<!-- DESCRIPTION -->
<textarea 
name="description"
placeholder="📝 Description (e.g. Famous for burgers, pizza, etc.)"
><?php echo $data['description']; ?></textarea><br><br>

<button name="update">Update</button>

</form>