<?php
session_start();
include "db.php";

$username = $_SESSION['username'];

$item = $_POST['item'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$total = $price * $quantity;

$sql = "INSERT INTO orders (username, item_name, quantity, total_price)
VALUES ('$username', '$item', '$quantity', '$total')";

mysqli_query($conn, $sql);

header("Location: success.php");
exit();
?>