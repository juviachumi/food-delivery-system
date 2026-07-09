<?php
include "db.php";

if(!isset($_GET['rid'])){
    header("Location: restaurants.php");
    exit();
}

$rid = $_GET['rid'];

/* FETCH RESTAURANT */
$restaurant = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM restaurants
WHERE id='$rid'
"));

/* FETCH MENU ITEMS */
$foods = mysqli_query($conn,"
SELECT * FROM menu_items
WHERE restaurant_id='$rid'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>
<?php echo $restaurant['name']; ?>
</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#0b0b0b;
    color:white;
}

/* NAVBAR */

.navbar{
    position:fixed;
    top:20px;
    left:50%;
    transform:translateX(-50%);

    width:92%;

    padding:18px 35px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    border-radius:24px;

    backdrop-filter:blur(14px);

    background:rgba(18,18,18,0.78);

    border:1px solid rgba(255,255,255,0.06);

    z-index:1000;
}

.logo{
    font-size:32px;
    font-weight:700;
    color:#ff3c3c;
}

.nav-links{
    display:flex;
    align-items:center;
    gap:28px;
}

.nav-links a{
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.nav-links a:hover{
    color:#ff3c3c;
}

.cart-btn{
    background:#ff3c3c;
    padding:12px 22px;
    border-radius:30px;
}

/* HERO */

.hero{
    width:92%;
    height:420px;

    margin:130px auto 0 auto;

    border-radius:35px;

    overflow:hidden;

    position:relative;
}

.hero img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.overlay{
    position:absolute;
    inset:0;

    background:
    linear-gradient(
        to right,
        rgba(0,0,0,0.82),
        rgba(0,0,0,0.25)
    );

    display:flex;
    align-items:end;

    padding:60px;
}

.overlay-content{
    max-width:650px;
}

.overlay h1{
    font-size:64px;
    margin-bottom:18px;
}

.overlay p{
    color:#ddd;
    line-height:1.8;
    font-size:17px;
    margin-bottom:18px;
}

.meta{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
}

.meta span{
    background:rgba(255,255,255,0.08);
    padding:10px 16px;
    border-radius:30px;
    font-size:14px;
    backdrop-filter:blur(10px);
}

/* SECTION */

.section{
    width:92%;
    margin:70px auto;
}

.section-title{
    font-size:42px;
    margin-bottom:35px;
}

/* GRID */

.food-grid{
    display:grid;

    grid-template-columns:
    repeat(2,1fr);

    gap:30px;
}

/* CARD */

.food-card{
    background:#141414;

    border-radius:28px;

    overflow:hidden;

    border:1px solid rgba(255,255,255,0.05);

    transition:0.35s;

    position:relative;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.35);
}

.food-card:hover{
    transform:translateY(-8px);

    border-color:
    rgba(255,60,60,0.2);

    box-shadow:
    0 18px 40px rgba(0,0,0,0.45);
}

.food-card img{
    width:100%;
    height:260px;
    object-fit:cover;
    transition:0.4s;
}

.food-card:hover img{
    transform:scale(1.06);
}

.food-info{
    padding:24px;
}

.food-info h3{
    font-size:30px;
    margin-bottom:12px;
}

.food-info p{
    color:#bcbcbc;
    line-height:1.7;
    margin-bottom:24px;
    font-size:15px;
}

/* PRICE ROW */

.price-cart{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
}

.price{
    color:#ff3c3c;
    font-size:28px;
    font-weight:700;
}

/* FORM */

.cart-form{
    display:flex;
    align-items:center;
    gap:12px;
}

.qty{
    width:70px;
    padding:12px;
    border:none;
    outline:none;

    border-radius:14px;

    background:#1f1f1f;
    color:white;

    text-align:center;
}

.add-btn{
    background:#ff3c3c;
    border:none;
    color:white;

    padding:13px 22px;

    border-radius:18px;

    cursor:pointer;

    font-weight:600;

    transition:0.3s;
}

.add-btn:hover{
    background:#ff2222;
}

/* EMPTY */

.empty{
    color:#999;
    font-size:18px;
}

/* MOBILE */

@media(max-width:950px){

    .food-grid{
        grid-template-columns:1fr;
    }

    .overlay{
        padding:35px;
    }

    .overlay h1{
        font-size:42px;
    }

    .navbar{
        flex-direction:column;
        gap:20px;
        padding:20px;
    }

    .nav-links{
        flex-wrap:wrap;
        justify-content:center;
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

        <a href="view_cart.php" class="cart-btn">
            View Cart
        </a>

    </div>

</div>

<!-- HERO -->

<div class="hero">

    <img src="<?php echo $restaurant['image']; ?>">

    <div class="overlay">

        <div class="overlay-content">

            <h1>
                <?php echo $restaurant['name']; ?>
            </h1>

            <p>
                <?php echo $restaurant['description']; ?>
            </p>

            <div class="meta">

                <span>
                    ⭐ <?php echo $restaurant['rating']; ?>
                </span>

                <span>
                    🚚 <?php echo $restaurant['delivery_time']; ?>
                </span>

                <span>
                    📍 <?php echo $restaurant['location']; ?>
                </span>

            </div>

        </div>

    </div>

</div>

<!-- MENU -->

<div class="section">

    <h2 class="section-title">
        Popular Dishes
    </h2>

    <div class="food-grid">

        <?php
        if(mysqli_num_rows($foods) > 0){

            while($food = mysqli_fetch_assoc($foods)){
        ?>

        <div class="food-card">

            <img src="<?php echo $food['image']; ?>">

            <div class="food-info">

                <h3>
                    <?php echo $food['name']; ?>
                </h3>

                <p>
                    <?php echo $food['description']; ?>
                </p>

                <div class="price-cart">

                    <div class="price">
                        ₹<?php echo $food['price']; ?>
                    </div>

                    <form
                    action="cart.php"
                    method="POST"
                    class="cart-form">

                        <input
                        type="hidden"
                        name="item"
                        value="<?php echo $food['name']; ?>">

                        <input
                        type="hidden"
                        name="price"
                        value="<?php echo $food['price']; ?>">

                        <input
                        type="hidden"
                        name="image"
                        value="<?php echo $food['image']; ?>">

                        <input
                        type="number"
                        name="quantity"
                        value="1"
                        min="1"
                        class="qty">

                        <button
                        type="submit"
                        class="add-btn">

                            Add

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <?php
            }

        } else {

            echo "

            <p class='empty'>

                No food items added yet

            </p>

            ";
        }
        ?>

    </div>

</div>

</body>
</html>