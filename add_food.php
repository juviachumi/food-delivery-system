<?php
include "db.php";
session_start();

/* FETCH RESTAURANTS */
$res = mysqli_query($conn, "SELECT * FROM restaurants");

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $restaurant_id = $_POST['restaurant_id'];
    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    /* IMAGE UPLOAD */
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $path = "uploads/".$image;
    move_uploaded_file($tmp, $path);

    $sql = "INSERT INTO menu_items
            (restaurant_id,item_name,description,price,image)
            VALUES
            ('$restaurant_id','$item_name','$description','$price','$path')";

    if(mysqli_query($conn,$sql)){
        $message = "Food item added successfully!";
    } else {
        $message = "Error adding item";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Food</title>

<style>
body{
    font-family:Arial;
    background:#0f0f0f;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:#1a1a1a;
    padding:30px;
    border-radius:20px;
    width:350px;
}

input,select{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border:none;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    background:red;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

</style>

</head>

<body>

<div class="box">

<h2>Add Food Item</h2>

<?php if($message!="") echo "<p>$message</p>"; ?>

<form method="POST" enctype="multipart/form-data">

    <select name="restaurant_id" required>

        <option value="">Select Restaurant</option>

        <?php while($r = mysqli_fetch_assoc($res)) { ?>
            <option value="<?php echo $r['id']; ?>">
                <?php echo $r['name']; ?>
            </option>
        <?php } ?>

    </select>

    <input type="text" name="item_name" placeholder="Food Name" required>

    <input type="text" name="description" placeholder="Description" required>

    <input type="number" name="price" placeholder="Price" required>

    <input type="file" name="image" required>

    <button type="submit">Add Item</button>

</form>

</div>

</body>
</html>