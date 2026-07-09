<?php
session_start();
include "db.php";

$username = $_SESSION['username'];

$result = mysqli_query($conn, "SELECT * FROM orders WHERE username='$username'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
</head>
<body style="font-family:Arial; text-align:center; background:#87CEEB;">

<h2>📦 My Orders</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <p>
        <?php echo $row['item_name']; ?> |
        Qty: <?php echo $row['quantity']; ?> |
        ₹<?php echo $row['total_price']; ?>
    </p>
<?php } ?>

<br>
<a href="menu.php">Back to Menu</a>

</body>
</html>