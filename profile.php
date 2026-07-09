<?php

session_start();
include "db.php";

/* LOGIN CHECK */
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}

$userPhone = $_SESSION['phone'] ?? '';

/* FETCH USER */
$userQuery = mysqli_query($conn, "
SELECT * FROM users WHERE phone='$userPhone'
");

$user = mysqli_fetch_assoc($userQuery);

$name = $user['name'] ?? '';
$email = $user['email'] ?? '';
$phone = $user['phone'] ?? '';

/* UPDATE PROFILE (ONLY VALID FIELDS) */
if (isset($_POST['saveProfile'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');

    $update = mysqli_query($conn, "
        UPDATE users SET
        name='$name',
        email='$email'
        WHERE phone='$userPhone'
    ");

    if (!$update) {
        die("Update Failed: " . mysqli_error($conn));
    }

    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;

    header("Location: profile.php");
    exit();
}

/* ORDERS */
$orderQuery = mysqli_query($conn, "
SELECT id, total_price, status, payment_method, created_at
FROM orders
WHERE user_phone='$userPhone'
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins;
}

body{
    background:#0b0b0b;
    color:white;
}

/* NAV */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 7%;
    background:#111;
    position:sticky;
    top:0;
    z-index:10;
}

.logo{
    color:#ff3c3c;
    font-size:30px;
    font-weight:700;
}

.nav-links a{
    color:#ccc;
    margin-left:18px;
    text-decoration:none;
}

.logout{
    background:#ff3c3c;
    padding:10px 18px;
    border-radius:25px;
    color:white !important;
}

/* 🔥 PREMIUM HERO BACKGROUND */
.hero{
    width:92%;
    margin:30px auto;
    padding:70px 50px;
    border-radius:30px;

    background:
    linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.85)),
    url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1200&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    border:1px solid rgba(255,255,255,0.05);
}

.hero-content{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.profile-left{
    display:flex;
    align-items:center;
    gap:25px;
}

.icon{
    width:110px;
    height:110px;
    border-radius:50%;
    background:rgba(255,255,255,0.05);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:40px;
    color:#ff3c3c;
    border:2px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(10px);
}

.hero h1{
    font-size:42px;
}

/* DASHBOARD */
.container{
    width:92%;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

/* CARD */
.card{
    background:#141414;
    padding:25px;
    border-radius:22px;
    border:1px solid rgba(255,255,255,0.06);
}

/* INPUT */
input{
    width:100%;
    padding:14px;
    margin-top:12px;
    border-radius:12px;
    border:none;
    background:#1f1f1f;
    color:white;
}

button{
    width:100%;
    padding:14px;
    margin-top:15px;
    border:none;
    border-radius:12px;
    background:#ff3c3c;
    color:white;
    font-weight:600;
}

/* ORDERS */
.order{
    background:#1a1a1a;
    padding:15px;
    border-radius:15px;
    margin-bottom:12px;
    border-left:4px solid #ff3c3c;
}

.status{
    color:#4caf50;
    font-weight:600;
}

/* MOBILE */
@media(max-width:900px){
    .container{
        grid-template-columns:1fr;
    }
    .hero-content{
        flex-direction:column;
        align-items:flex-start;
        gap:20px;
    }
}

</style>

</head>

<body>

<!-- NAV -->
<div class="navbar">

<div class="logo">juvels.</div>

<div class="nav-links">
    <a href="menu.php">Menu</a>
    <a href="view_cart.php">Cart</a>
    <a href="foodWelcome.html">About</a>
    <a href="logout.php" class="logout">Logout</a>
</div>

</div>

<!-- HERO -->
<div class="hero">

<div class="hero-content">

<div class="profile-left">

<div class="icon">
<i class="fa fa-user"></i>
</div>

<div>
<h1><?php echo $name ?: "User"; ?></h1>
<p>📞 <?php echo $phone; ?></p>
<p>✉️ <?php echo $email ?: "No email"; ?></p>
</div>

</div>

</div>

</div>

<!-- CONTENT -->
<div class="container">

<!-- EDIT -->
<div class="card">

<h2>Edit Profile</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo $name; ?>" placeholder="Name">

<input type="email" name="email" value="<?php echo $email; ?>" placeholder="Email">

<button name="saveProfile">Save Changes</button>

</form>

</div>

<!-- ORDERS -->
<div class="card">

<h2>Your Orders</h2>

<?php

if ($orderQuery && mysqli_num_rows($orderQuery) > 0) {

while ($order = mysqli_fetch_assoc($orderQuery)) {

$status = $order['status'] ?? 'pending';
$total = $order['total_price'] ?? 0;

echo "

<div class='order'>

<h3>#{$order['id']}</h3>
<p>₹{$total}</p>
<p>{$order['payment_method']}</p>
<p class='status'>{$status}</p>
<p>{$order['created_at']}</p>

</div>

";
}

} else {
echo "<p style='color:#888;'>No orders yet</p>";
}

?>

</div>

</div>
<!-- FOOTER -->
<style>
.footer{
    margin-top:60px;
    background:#0f0f0f;
    border-top:1px solid rgba(255,255,255,0.06);
    padding:60px 7% 20px;
}

.footer-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:40px;
    margin-bottom:40px;
}

.footer-column h3{
    color:#ff3c3c;
    margin-bottom:15px;
    font-size:18px;
}

.footer-column a{
    display:block;
    color:#aaa;
    text-decoration:none;
    margin-bottom:10px;
    font-size:14px;
    transition:0.3s;
}

.footer-column a:hover{
    color:#fff;
    padding-left:5px;
}

.copyright{
    text-align:center;
    color:#666;
    font-size:13px;
    border-top:1px solid rgba(255,255,255,0.05);
    padding-top:20px;
}

/* RESPONSIVE */
@media(max-width:900px){
    .footer-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:500px){
    .footer-grid{
        grid-template-columns:1fr;
        text-align:center;
    }

    .footer-column a:hover{
        padding-left:0;
    }
}
</style>

<div class="footer">

    <div class="footer-grid">

        <div class="footer-column">
            <h3>Company</h3>
            <a href="about.php">About Us</a>
            <a href="#">Partner With Us</a>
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
            <a href="#">Food Delivery</a>
        </div>

        <div class="footer-column">
            <h3>Get The App</h3>
            <a href="#">Google Play</a>
            <a href="#">App Store</a>
        </div>

    </div>

    <div class="copyright">
        © 2026 Juvels. All rights reserved.
    </div>

</div>
</html>