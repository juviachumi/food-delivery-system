<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$restaurants = mysqli_query($conn,"
SELECT * FROM restaurants
ORDER BY id DESC
");

$foods = mysqli_query($conn,"
SELECT menu_items.*, restaurants.name AS restaurant_name
FROM menu_items
LEFT JOIN restaurants
ON menu_items.restaurant_id = restaurants.id
ORDER BY menu_items.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Juvels Admin Dashboard</title>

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
    min-height:100vh;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#111;
    border-right:1px solid rgba(255,255,255,0.06);
    padding:30px 25px;
}

.logo{
    font-size:34px;
    font-weight:700;
    color:#ff3c3c;
    margin-bottom:50px;
}

.sidebar-menu{
    display:flex;
    flex-direction:column;
    gap:18px;
}

.sidebar-menu a{
    text-decoration:none;
    color:#ccc;
    padding:14px 18px;
    border-radius:14px;
    transition:0.3s;
    font-weight:500;
    background:#171717;
}

.sidebar-menu a:hover{
    background:#ff3c3c;
    color:white;
    transform:translateX(4px);
}

/* MAIN */

.main{
    margin-left:260px;
    padding:35px;
}

/* TOPBAR */

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;
}

.topbar h1{
    font-size:42px;
}

.topbar p{
    color:#999;
    margin-top:6px;
}

.admin-badge{
    background:#171717;
    padding:14px 22px;
    border-radius:18px;
    border:1px solid rgba(255,255,255,0.06);
}

/* ACTION BUTTONS */

.action-buttons{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
    margin-bottom:35px;
}

.add-btn{
    text-decoration:none;
    color:white;
    background:#ff3c3c;
    padding:15px 24px;
    border-radius:16px;
    font-weight:600;
    transition:0.3s;
    box-shadow:0 8px 20px rgba(255,60,60,0.18);
}

.add-btn:hover{
    transform:translateY(-3px);
}

/* SECTION */

.section-title{
    font-size:30px;
    margin-bottom:25px;
    margin-top:10px;
}

/* GRID */

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
    margin-bottom:60px;
}

/* CARD */

.card{
    background:#151515;
    border-radius:24px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.05);
    transition:0.3s;
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
}

.card:hover{
    transform:translateY(-5px);
    border-color:rgba(255,60,60,0.25);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

/* CONTENT */

.content{
    padding:22px;
}

.content h2{
    font-size:24px;
    margin-bottom:10px;
}

.content p{
    color:#aaa;
    margin-bottom:10px;
    line-height:1.6;
    font-size:14px;
}

.meta{
    display:flex;
    justify-content:space-between;
    margin-top:15px;
    color:#ccc;
    font-size:14px;
}

.rating{
    color:#ffd54f;
    font-weight:600;
}

/* FOOD */

.food-price{
    color:#ff3c3c;
    font-size:22px;
    font-weight:700;
    margin-top:12px;
}

.restaurant-tag{
    display:inline-block;
    background:#202020;
    padding:8px 14px;
    border-radius:30px;
    margin-top:12px;
    font-size:13px;
    color:#ddd;
}

/* BUTTONS */

.buttons{
    display:flex;
    gap:12px;
    margin-top:20px;
}

.btn{
    flex:1;
    text-align:center;
    padding:12px;
    border-radius:14px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.edit{
    background:#2196f3;
    color:white;
}

.delete{
    background:#ff3c3c;
    color:white;
}

.btn:hover{
    transform:translateY(-2px);
}

/* EMPTY */

.empty{
    background:#151515;
    padding:30px;
    border-radius:20px;
    color:#888;
}

/* MOBILE */

@media(max-width:900px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
        border-right:none;
        border-bottom:1px solid rgba(255,255,255,0.06);
    }

    .main{
        margin-left:0;
    }

    .topbar{
        flex-direction:column;
        align-items:flex-start;
        gap:20px;
    }

    .grid{
        grid-template-columns:1fr;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        juvels.
    </div>

    <div class="sidebar-menu">

        <a href="dashboard.php">
            Dashboard
        </a>

        <a href="add_restaurant.php">
            Add Restaurant
        </a>

        <a href="add_food.php">
            Add Food Item
        </a>

        <a href="../restaurants.php">
            View Website
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

<!-- MAIN -->

<div class="main">

    <!-- TOP -->

    <div class="topbar">

        <div>

            <h1>
                Admin Dashboard
            </h1>

            <p>
                Manage restaurants, food items, offers and delivery content
            </p>

        </div>

        <div class="admin-badge">
            Logged in as <b>juvels</b>
        </div>

    </div>

    <!-- ACTIONS -->

    <div class="action-buttons">

        <a href="add_restaurant.php" class="add-btn">
            + Add Restaurant
        </a>

        <a href="add_food.php" class="add-btn">
            + Add Food Item
        </a>

    </div>

    <!-- RESTAURANTS -->

    <h2 class="section-title">
        Restaurants
    </h2>

    <div class="grid">

    <?php

    if(mysqli_num_rows($restaurants)>0){

        while($r=mysqli_fetch_assoc($restaurants)){

    ?>

        <div class="card">

            <img src="<?php echo $r['image']; ?>">

            <div class="content">

                <h2>
                    <?php echo $r['name']; ?>
                </h2>

                <p>
                    📍 <?php echo $r['location']; ?>
                </p>

                <p>
                    <?php echo $r['description']; ?>
                </p>

                <div class="meta">

                    <span class="rating">
                        ⭐ <?php echo $r['rating']; ?>
                    </span>

                    <span>
                        <?php echo $r['delivery_time']; ?>
                    </span>

                </div>

                <div class="buttons">

                    <a
                    class="btn edit"
                    href="edit_restaurant.php?id=<?php echo $r['id']; ?>">

                        Edit

                    </a>

                    <a
                    class="btn delete"
                    href="delete_restaurant.php?id=<?php echo $r['id']; ?>"
                    onclick="return confirm('Delete this restaurant?')">

                        Delete

                    </a>

                </div>

            </div>

        </div>

    <?php

        }

    } else {

        echo "<div class='empty'>No restaurants added yet.</div>";
    }

    ?>

    </div>

    <!-- FOOD ITEMS -->

    <h2 class="section-title">
        Food Items
    </h2>

    <div class="grid">

    <?php

    if(mysqli_num_rows($foods)>0){

        while($f=mysqli_fetch_assoc($foods)){

    ?>

        <div class="card">

            <img src="<?php echo $f['image']; ?>">

            <div class="content">

                <h2>
                    <?php echo $f['name']; ?>
                </h2>

                <p>
                    <?php echo $f['description']; ?>
                </p>

                <div class="food-price">
                    ₹<?php echo $f['price']; ?>
                </div>

                <div class="restaurant-tag">
                    🍴 <?php echo $f['restaurant_name']; ?>
                </div>

                <div class="buttons">

                    <a
                    class="btn edit"
                    href="edit_food.php?id=<?php echo $f['id']; ?>">

                        Edit

                    </a>

                    <a
                    class="btn delete"
                    href="delete_food.php?id=<?php echo $f['id']; ?>"
                    onclick="return confirm('Delete this food item?')">

                        Delete

                    </a>

                </div>

            </div>

        </div>

    <?php

        }

    } else {

        echo "<div class='empty'>No food items added yet.</div>";
    }

    ?>

    </div>

</div>

</body>
</html>