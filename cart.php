<?php
session_start();

/* GET VALUES FROM FORM */

$item = $_POST['item'];

$price = floatval($_POST['price']);

$quantity = intval($_POST['quantity']);

$image = $_POST['image'];

/* IMPORTANT */
$menu_item_id = intval($_POST['menu_item_id']);


/* CREATE CART IF NOT EXISTS */

if(!isset($_SESSION['cart'])){

    $_SESSION['cart'] = [];

}


/* CHECK IF ITEM ALREADY EXISTS */

$found = false;

foreach($_SESSION['cart'] as &$cartItem){

    if($cartItem['id'] == $menu_item_id){

        $cartItem['quantity'] += $quantity;

        $found = true;

        break;
    }

}


/* ADD NEW ITEM */

if(!$found){

    $_SESSION['cart'][] = [

        'id' => $menu_item_id,

        'item' => $item,

        'price' => $price,

        'quantity' => $quantity,

        'image' => $image

    ];

}


/* GO BACK */

if(isset($_SERVER['HTTP_REFERER'])){

    header("Location: " . $_SERVER['HTTP_REFERER']);

}else{

    header("Location: menu.php");

}

exit();
?>