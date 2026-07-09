<?php

session_start();

/* REMOVE ITEM */

if(isset($_GET['remove'])){

    $index = $_GET['remove'];

    unset($_SESSION['cart'][$index]);

    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

/* CHECK LOGIN STATUS */

$isLoggedIn = false;

if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){

    $isLoggedIn = true;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Juvels Cart</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#090909;
    color:white;
    min-height:100vh;
}

/* NAVBAR */

.navbar{
    width:100%;
    padding:25px 7%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid rgba(255,255,255,0.08);
    background:#0f0f0f;
    position:sticky;
    top:0;
    z-index:1000;
}

.logo{
    font-size:34px;
    font-weight:700;
    color:#ff3c3c;
    letter-spacing:1px;
}

.nav-links{
    display:flex;
    gap:35px;
    align-items:center;
}

.nav-links a{
    color:#d4d4d4;
    text-decoration:none;
    font-size:16px;
    transition:0.3s;
}

.nav-links a:hover{
    color:#ff3c3c;
}

.menu-btn{
    background:#ff3c3c;
    padding:12px 24px;
    border-radius:40px;
    color:white !important;
    font-weight:600;
}

.menu-btn:hover{
    background:#ff2020;
}

/* PAGE TITLE */

.page-header{
    text-align:center;
    padding:70px 20px 40px;
}

.page-header h1{
    font-size:60px;
    font-weight:700;
    margin-bottom:12px;
}

.page-header p{
    color:#9e9e9e;
    font-size:18px;
}

/* CART CONTAINER */

.cart-container{
    width:92%;
    max-width:1350px;
    margin:auto;
    padding-bottom:70px;
}

.cart-card{
    background:#141414;

    border-left:4px solid #ff3c3c;

    border-radius:28px;

    padding:25px;

    margin-bottom:28px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    transition:0.3s;

    box-shadow:0 10px 30px rgba(0,0,0,0.35);
}

.cart-card:hover{
    transform:translateY(-4px);
}

.left{
    display:flex;
    align-items:center;
    gap:25px;
}

.left img{
    width:140px;
    height:140px;
    object-fit:cover;
    border-radius:22px;
}

.food-details h2{
    font-size:30px;
    margin-bottom:12px;
    font-weight:600;
}

.food-details p{
    color:#a1a1a1;
    font-size:17px;
    margin-bottom:8px;
}

.subtotal{
    margin-top:14px;
    color:#ff4b4b;
    font-size:24px;
    font-weight:700;
}

.remove-btn{
    background:#ff3c3c;
    color:white;
    text-decoration:none;
    padding:14px 24px;
    border-radius:40px;
    font-weight:600;
    transition:0.3s;
}

.remove-btn:hover{
    background:#ff1f1f;
}

/* TOTAL BOX */

.total-box{
    margin-top:40px;
    background:#141414;
    border-radius:28px;
    padding:40px;
    text-align:right;
    font-size:42px;
    font-weight:700;

    border-left:4px solid #ff3c3c;

    box-shadow:0 10px 30px rgba(0,0,0,0.35);
}

.total-box span{
    color:#ff3c3c;
}

/* BUTTON ROW */

.button-row{
    display:flex;
    justify-content:center;
    gap:25px;
    margin-top:45px;
}

.btn{
    text-decoration:none;
    padding:16px 34px;
    border-radius:45px;
    font-size:17px;
    font-weight:600;
    transition:0.3s;
}

.back-btn{
    background:#222;
    color:white;
}

.back-btn:hover{
    background:#333;
}

.checkout-btn{
    background:#ff3c3c;
    color:white;
}

.checkout-btn:hover{
    background:#ff1f1f;
}

/* EMPTY CART */

.empty-cart{
    background:#141414;
    border-radius:30px;
    padding:80px 30px;
    text-align:center;
    font-size:34px;
    color:#9e9e9e;

    border-left:4px solid #ff3c3c;

    box-shadow:0 10px 30px rgba(0,0,0,0.35);
}

.empty-cart p{
    margin-top:10px;
    font-size:18px;
    color:#666;
}

/* MOBILE */

@media(max-width:950px){

    .navbar{
        flex-direction:column;
        gap:20px;
    }

    .nav-links{
        flex-wrap:wrap;
        justify-content:center;
    }

    .page-header h1{
        font-size:42px;
    }

    .cart-card{
        flex-direction:column;
        text-align:center;
        gap:30px;
    }

    .left{
        flex-direction:column;
    }

    .left img{
        width:100%;
        max-width:320px;
        height:230px;
    }

    .button-row{
        flex-direction:column;
        align-items:center;
    }

    .total-box{
        text-align:center;
        font-size:34px;
    }
}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

    <div class="logo">
        juvels.
    </div>

    <div class="nav-links">

        <a href="menu.php">Home</a>

        <a href="restaurants.php">Restaurants</a>

        <a href="offers.php">Offers</a>

        <a href="about.php">About</a>

        <?php

        if($isLoggedIn){

            echo "<a href='#'>👋 ".$_SESSION['phone']."</a>";

        } else {

            echo "<a href='login.php'>Sign In</a>";
        }

        ?>

        <a href="menu.php" class="menu-btn">
            Back To Menu
        </a>

    </div>

</div>

<!-- HEADER -->

<div class="page-header">

    <h1>Your Cart</h1>

    <p>
        Review your selected dishes before checkout
    </p>

</div>

<!-- CART -->

<div class="cart-container">

<?php

$total = 0;

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

    foreach($_SESSION['cart'] as $index => $item){

        $price = isset($item['price']) ? intval($item['price']) : 0;

        $quantity = isset($item['quantity']) ? intval($item['quantity']) : 1;

        $subtotal = $price * $quantity;

        $total += $subtotal;

        $image = isset($item['image']) ? $item['image'] : '';

        if(empty($image)){
            $image = "images/defaultfood.jpg";
        }

        echo "

        <div class='cart-card'>

            <div class='left'>

                <img src='$image'>

                <div class='food-details'>

                    <h2>{$item['item']}</h2>

                    <p>Price: ₹{$price}</p>

                    <p>Quantity: {$quantity}</p>

                    <div class='subtotal'>
                        Subtotal: ₹{$subtotal}
                    </div>

                </div>

            </div>

            <a href='view_cart.php?remove=$index' class='remove-btn'>
                Remove
            </a>

        </div>

        ";
    }

    echo "

    <div class='total-box'>

        Grand Total: <span>₹$total</span>

    </div>

    ";
}
else{

    echo "

    <div class='empty-cart'>

        Your cart is empty

        <p>
            Add delicious food from the menu 🍔
        </p>

    </div>

    ";
}

?>

<!-- BUTTONS -->

<div class="button-row">

    <a href="menu.php" class="btn back-btn">
        Continue Shopping
    </a>

    <?php

    if($isLoggedIn){

        echo '

        <a href="checkout.php" class="btn checkout-btn">
            Proceed To Checkout
        </a>

        ';

    } else {

        echo '

        <a href="login.php" class="btn checkout-btn">
            Login To Checkout
        </a>

        ';
    }

    ?>

</div>

</div>

</body>
</html>