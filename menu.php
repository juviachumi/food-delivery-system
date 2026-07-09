<?php
include "db.php";

/* ONLY 3 RESTAURANTS FOR HOMEPAGE */
$sql = "SELECT * FROM restaurants ORDER BY id DESC LIMIT 3";
$result = mysqli_query($conn, $sql);

/* BEST SELLING / RANDOM FOOD ITEMS */
$foodSql = "
SELECT menu_items.*, restaurants.name AS restaurant_name
FROM menu_items
JOIN restaurants
ON menu_items.restaurant_id = restaurants.id
ORDER BY RAND()
LIMIT 3
";

$foodResult = mysqli_query($conn, $foodSql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Juvels Food Delivery</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#0f0f0f;
            color:white;
        }

        .container{
            width:100%;
            padding-bottom:50px;
        }

        /* NAVBAR */

        .navbar{
            position:fixed;
            top:20px;
            left:50%;
            transform:translateX(-50%);
            width:92%;
            padding:18px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-radius:25px;
            backdrop-filter:blur(14px);
            background:rgba(20,20,20,0.75);
            border:1px solid rgba(255,255,255,0.08);
            z-index:1000;
        }

        .logo{
            font-size:34px;
            font-weight:bold;
            color:#ff3c3c;
        }

        .nav-links{
            display:flex;
            gap:32px;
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
            color:white;
            text-decoration:none;
            padding:12px 24px;
            border-radius:30px;
            font-weight:bold;
        }

        .nav-right{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .profile-btn{
            width:48px;
            height:48px;
            border-radius:50%;
            background:white;
            display:flex;
            justify-content:center;
            align-items:center;
            text-decoration:none;
            color:black;
            font-size:22px;
        }

        /* HERO */

        .hero{
            width:92%;
            height:420px;
            margin:130px auto 0 auto;

            background:
            linear-gradient(
                to right,
                rgba(0,0,0,0.85),
                rgba(0,0,0,0.35)
            ),
            url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=1400&auto=format&fit=crop');

            background-size:cover;
            background-position:center;

            border-radius:35px;

            display:flex;
            align-items:center;

            padding:60px;

            transition:1s ease;
        }

        .hero-content{
            max-width:600px;
            position:relative;
        }

        .location{
            color:#ddd;
            font-size:18px;
            margin-bottom:18px;
        }

        .hero h1{
            font-size:62px;
            line-height:1.1;
            margin-bottom:20px;
        }

        .hero p{
            color:#bbb;
            font-size:18px;
            line-height:1.6;
            margin-bottom:35px;
        }

        /* SEARCH */

        .search-wrapper{
            position:relative;
            width:100%;
            max-width:520px;
        }

        .search-box{
            display:flex;
            background:white;
            border-radius:50px;
            overflow:hidden;
        }

        .search-box input{
            flex:1;
            padding:20px;
            border:none;
            outline:none;
            font-size:16px;
        }

        .search-box button{
            background:#ff3c3c;
            color:white;
            border:none;
            padding:0 35px;
            cursor:pointer;
            font-weight:bold;
        }

        .search-results{
            position:absolute;
            width:100%;
            background:#161616;
            margin-top:10px;
            border-radius:20px;
            overflow:hidden;
            display:none;
            z-index:999;
            border:1px solid rgba(255,255,255,0.06);
        }

        .search-item{
            padding:15px 20px;
            border-bottom:1px solid rgba(255,255,255,0.05);
            transition:0.3s;
        }

        .search-item:hover{
            background:#222;
        }

        .search-item a{
            color:white;
            text-decoration:none;
        }

        .search-type{
            color:#ff3c3c;
            font-size:12px;
            margin-bottom:5px;
        }

        /* SECTION */

        .section{
            width:92%;
            margin:80px auto 0 auto;
        }

        .section-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:35px;
        }

        .section-title{
            font-size:42px;
        }

        .section-title span{
            color:#ff3c3c;
        }

        .view-all{
            color:#ff3c3c;
            text-decoration:none;
            font-size:32px;
            font-weight:bold;
        }

        /* RESTAURANTS */

        .restaurant-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:30px;
        }

        .card-link{
            text-decoration:none;
            color:inherit;
        }

        .card{
            background:#161616;
            border-radius:22px;
            overflow:hidden;
            border:1px solid rgba(255,255,255,0.05);
            transition:0.4s;
            position:relative;
        }

        .card:hover{
            transform:translateY(-8px);
        }

        .card img{
            width:100%;
            height:220px;
            object-fit:cover;
        }

        .rating{
            position:absolute;
            top:15px;
            right:15px;
            background:#111;
            padding:7px 12px;
            border-radius:30px;
            font-size:13px;
            color:#ffd700;
        }

        .info{
            padding:22px;
        }

        .info h2{
            margin-bottom:10px;
            font-size:24px;
        }

        .info p{
            color:#aaa;
            margin-bottom:18px;
            line-height:1.6;
            font-size:14px;
        }

        .meta{
            display:flex;
            justify-content:space-between;
            margin-bottom:20px;
            font-size:13px;
            color:#888;
        }

        .open{
            color:#1db954;
            font-weight:600;
        }

        .menu-btn{
            background:#ff3c3c;
            color:white;
            padding:12px 20px;
            border-radius:30px;
            text-decoration:none;
            display:inline-block;
            font-weight:600;
        }

        /* FOOD */

        .food-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:30px;
        }

        .food-card{
            background:#161616;
            border-radius:22px;
            overflow:hidden;
            border:1px solid rgba(255,255,255,0.05);
            transition:0.4s;
        }

        .food-card:hover{
            transform:translateY(-8px);
        }

        .food-card img{
            width:100%;
            height:220px;
            object-fit:cover;
        }

        .food-info{
            padding:20px;
        }

        .food-info h3{
            margin-bottom:10px;
            font-size:22px;
        }

        .food-info p{
            color:#aaa;
            margin-bottom:15px;
            font-size:14px;
        }

        .restaurant-tag{
            color:#ff3c3c;
            font-size:13px;
            margin-bottom:15px;
        }

        .price-cart{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .price{
            color:#ff3c3c;
            font-size:24px;
            font-weight:bold;
        }

        .add-btn{
            background:#ff3c3c;
            color:white;
            border:none;
            padding:10px 18px;
            border-radius:20px;
            cursor:pointer;
            font-weight:600;
        }

        /* FOOTER */

        .footer{
            width:92%;
            margin:100px auto 0 auto;
            background:#151515;
            border-radius:30px;
            padding:60px;
        }

        .footer-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:40px;
        }

        .footer-column h3{
            margin-bottom:22px;
            font-size:22px;
        }

        .footer-column a{
            display:block;
            color:#999;
            margin-bottom:14px;
            text-decoration:none;
        }

        .footer-column a:hover{
            color:#ff3c3c;
        }

        .copyright{
            text-align:center;
            margin-top:50px;
            color:#666;
        }

        @media(max-width:1000px){

            .restaurant-grid,
            .food-grid{
                grid-template-columns:1fr 1fr;
            }
        }

        @media(max-width:700px){

            .restaurant-grid,
            .food-grid{
                grid-template-columns:1fr;
            }
        }

    </style>
</head>

<body>

<div class="container">

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">juvels.</div>

        <div class="nav-links">
            <a href="restaurants.php">Restaurants</a>
            <a href="offers.php">Offers</a>
            <a href="categories.php">Categories</a>
            <a href="foodWelcome.html">About</a>
        </div>

        <div class="nav-right">

            <a href="profile.php" class="profile-btn">
                👤
            </a>

            <a href="view_cart.php" class="cart-btn">
                View Cart
            </a>

        </div>

    </div>

    <!-- HERO -->

    <div class="hero" id="heroSlider">

        <div class="hero-content">

            <div class="location">
                📍 Dimapur
            </div>

            <h1>
                Premium Food <br>
                Delivered Fast
            </h1>

            <p>
                Discover top restaurants and order your favorite meals instantly.
            </p>

            <div class="search-wrapper">

                <div class="search-box">

                    <input
                    type="text"
                    id="searchInput"
                    placeholder="Search food or restaurants">

                    <button>
                        Search
                    </button>

                </div>

                <div class="search-results" id="searchResults"></div>

            </div>

        </div>

    </div>

    <!-- RESTAURANTS -->

    <div class="section">

        <div class="section-header">

            <h2 class="section-title">
                Top <span>Restaurants</span>
            </h2>

            <a href="restaurants.php" class="view-all">
                →
            </a>

        </div>

        <div class="restaurant-grid">

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

            <a class="card-link"
            href="restaurant_menu.php?rid=<?php echo $row['id']; ?>">

                <div class="card">

                    <div class="rating">
                        ⭐ <?php echo $row['rating']; ?>
                    </div>

                    <img src="<?php echo $row['image']; ?>">

                    <div class="info">

                        <h2>
                            <?php echo $row['name']; ?>
                        </h2>

                        <p>
                            <?php echo $row['description']; ?>
                        </p>

                        <div class="meta">

                            <span class="open">
                            ● Open
                            </span>

                            <span>
                                <?php echo $row['delivery_time']; ?>
                            </span>

                        </div>

                        <span class="menu-btn">
                            View Menu
                        </span>

                    </div>

                </div>

            </a>

            <?php } ?>

        </div>

    </div>

    <!-- FOOD ITEMS -->

    <div class="section">

        <div class="section-header">

            <h2 class="section-title">
                Best Selling <span>Dishes</span>
            </h2>

        </div>

        <div class="food-grid">

            <?php while($food = mysqli_fetch_assoc($foodResult)){ ?>

            <div class="food-card">

                <img src="<?php echo $food['image']; ?>">

                <div class="food-info">

                    <h3>
                        <?php echo $food['name']; ?>
                    </h3>

                    <div class="restaurant-tag">
                        <?php echo $food['restaurant_name']; ?>
                    </div>

                    <p>
                        <?php echo $food['description']; ?>
                    </p>

                    <div class="price-cart">

                        <div class="price">
                            ₹<?php echo $food['price']; ?>
                        </div>

                        <form action="cart.php" method="POST">

                            <input type="hidden" name="item"
                            value="<?php echo $food['name']; ?>">

                            <input type="hidden" name="price"
                            value="<?php echo $food['price']; ?>">

                            <input type="hidden" name="image"
                            value="<?php echo $food['image']; ?>">

                            <input type="hidden" name="quantity"
                            value="1">

                            <!-- IMPORTANT FIX -->
                            <input type="hidden" name="menu_item_id"
                            value="<?php echo $food['id']; ?>">

                            <button class="add-btn">
                                Add
                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <?php } ?>

        </div>

    </div>

    <!-- FOOTER -->

    <div class="footer">

        <div class="footer-grid">

            <div class="footer-column">

                <h3>Company</h3>

                <a href="#">About Us</a>
                <a href="#">Careers</a>
                <a href="#">Blog</a>

            </div>

            <div class="footer-column">

                <h3>Support</h3>

                <a href="#">Help Center</a>
                <a href="#">Terms</a>
                <a href="#">Privacy Policy</a>

            </div>

            <div class="footer-column">

                <h3>Explore</h3>

                <a href="offers.php">Offers</a>
                <a href="restaurants.php">Restaurants</a>

            </div>

            <div class="footer-column">

                <h3>Get App</h3>

                <a href="#">Google Play</a>
                <a href="#">App Store</a>

            </div>

        </div>

        <div class="copyright">
            © 2026 Juvels. All rights reserved.
        </div>

    </div>

</div>

<script>

/* HERO SLIDER */

const hero = document.getElementById("heroSlider");

const images = [

"https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=1400&auto=format&fit=crop",

"https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1400&auto=format&fit=crop",

"https://images.unsplash.com/photo-1552566626-52f8b828add9?q=80&w=1400&auto=format&fit=crop"

];

let current = 0;

setInterval(() => {

current++;

if(current >= images.length){
current = 0;
}

hero.style.background =
"linear-gradient(to right, rgba(0,0,0,0.85), rgba(0,0,0,0.35)), url('" + images[current] + "')";

hero.style.backgroundSize = "cover";
hero.style.backgroundPosition = "center";

},10000);

/* LIVE SEARCH */

const searchInput =
document.getElementById("searchInput");

const resultsBox =
document.getElementById("searchResults");

searchInput.addEventListener("keyup", function(){

let input =
this.value.toLowerCase().trim();

if(input === ""){
resultsBox.style.display = "none";
return;
}

let html = "";

<?php

$searchRestaurants =
mysqli_query($conn,"SELECT * FROM restaurants");

while($r=mysqli_fetch_assoc($searchRestaurants)){
?>

if("<?php echo strtolower($r['name']); ?>"
.includes(input)){

html += `
<div class="search-item">
<a href="restaurant_menu.php?rid=<?php echo $r['id']; ?>">

<div class="search-type">
Restaurant
</div>

<?php echo $r['name']; ?>

</a>
</div>
`;

}

<?php } ?>

<?php

$searchFoods =
mysqli_query($conn,"
SELECT menu_items.*, restaurants.id as rid
FROM menu_items
JOIN restaurants
ON menu_items.restaurant_id = restaurants.id
");

while($f=mysqli_fetch_assoc($searchFoods)){
?>

if("<?php echo strtolower($f['name']); ?>"
.includes(input)){

html += `
<div class="search-item">
<a href="restaurant_menu.php?rid=<?php echo $f['rid']; ?>">

<div class="search-type">
Food Item
</div>

<?php echo $f['name']; ?>

</a>
</div>
`;

}

<?php } ?>

if(html === ""){
html = `
<div class="search-item">
No results found
</div>
`;
}

resultsBox.innerHTML = html;
resultsBox.style.display = "block";

});

document.addEventListener("click", function(e){

if(!e.target.closest(".search-wrapper")){
resultsBox.style.display = "none";
}

});

</script>

</body>
</html>