<?php
session_start();
include "db.php";

/* LOGIN CHECK */
if (!isset($_SESSION['loggedin'])) {
    $_SESSION['redirect_after_login'] = "checkout.php";
    header("Location: login.php");
    exit();
}

/* CART CHECK */
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: menu.php");
    exit();
}

/* TOTAL */
$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

/* EXTRA FEES */
$delivery_fee = 40;
$handling_fee = 10;

$total_with_fees = $total + $delivery_fee + $handling_fee;

/* CHECK FIRST ORDER */
$user_phone = $_SESSION['phone'] ?? '';

$checkFirst = mysqli_query($conn,"
SELECT id FROM orders
WHERE user_phone='$user_phone'
LIMIT 1
");

$isFirstOrder = mysqli_num_rows($checkFirst) == 0;

/* PLACE ORDER */
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $user_id = $_SESSION['user_id'] ?? 0;

    $customer_name =
    $_SESSION['name'] ?? 'Guest';

    $user_phone =
    $_SESSION['phone'] ?? '';

    $payment_method =
    $_POST['paymentMethod'];

    $address =
    mysqli_real_escape_string(
        $conn,
        $_POST['address']
    );

    $location =
    mysqli_real_escape_string(
        $conn,
        $_POST['location']
    );

    $offer =
    $_POST['offer'] ?? '';

    /* DISCOUNTS */

    $discount = 0;

    if(
        $offer == "BURGER"
        &&
        $isFirstOrder
    ){
        $discount = 120;
    }

    if(
        $offer == "30OFF"
        &&
        $total_with_fees >= 699
    ){
        $discount =
        $total_with_fees * 0.30;
    }

    if(
        $offer == "FREEDEL"
        &&
        $total_with_fees >= 499
    ){
        $discount = 50;
    }

    $final_total =
    $total_with_fees - $discount;

    $status = "pending";

    /* INSERT ORDER */

    $sql = "
    INSERT INTO orders
    (
        customer_name,
        user_phone,
        address,
        total_price,
        status,
        created_at,
        user_id,
        payment_method,
        live_location
    )
    VALUES
    (
        '$customer_name',
        '$user_phone',
        '$address',
        '$final_total',
        '$status',
        NOW(),
        '$user_id',
        '$payment_method',
        '$location'
    )
    ";

    $result = mysqli_query($conn,$sql);

    if(!$result){
        die(
        "Order Failed: "
        .
        mysqli_error($conn)
        );
    }

    $order_id =
    mysqli_insert_id($conn);

    /* ORDER ITEMS */

    foreach($_SESSION['cart'] as $item){

        /* SAFETY CHECK */

        if(
            !isset($item['id'])
            ||
            empty($item['id'])
        ){
            continue;
        }

        $menu_item_id =
        intval($item['id']);

        $qty =
        intval($item['quantity']);

        $price =
        floatval($item['price']);

        $sql2 = "
        INSERT INTO order_items
        (
            order_id,
            menu_item_id,
            quantity,
            price
        )
        VALUES
        (
            '$order_id',
            '$menu_item_id',
            '$qty',
            '$price'
        )
        ";

        $insertItem =
        mysqli_query($conn,$sql2);

        if(!$insertItem){

            die(
            "Order Item Error: "
            .
            mysqli_error($conn)
            );

        }

    }

    unset($_SESSION['cart']);

    echo "
    <script>
    alert('Order Placed Successfully!');
    window.location='menu.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Checkout</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    padding:40px;
    background:#0b0b0b;
    color:white;
    font-family:Poppins;
}

.container{
    max-width:750px;
    margin:auto;
    background:#141414;
    padding:30px;
    border-radius:25px;
}

h1{
    text-align:center;
    color:#ff3c3c;
}

.input-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    color:#ccc;
}

input,
textarea,
select{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:none;
    background:#1f1f1f;
    color:white;
}

textarea{
    height:100px;
}

.btn{
    width:100%;
    padding:15px;
    background:#ff3c3c;
    border:none;
    border-radius:12px;
    color:white;
    font-size:18px;
    cursor:pointer;
}

.hidden{
    display:none;
}

.map-box{
    margin-top:10px;
    display:none;
    border-radius:15px;
    overflow:hidden;
}

iframe{
    width:100%;
    height:250px;
    border:none;
}

.offer-box{
    background:#1f1f1f;
    border:1px solid rgba(255,60,60,0.3);
    padding:15px;
    border-radius:12px;
}

.offer-title{
    color:#ff3c3c;
    font-weight:600;
    margin-bottom:10px;
}

.small{
    font-size:13px;
    color:#aaa;
}

.price-box{
    background:#1f1f1f;
    padding:15px;
    border-radius:12px;
}

.location-btn{
    padding:10px;
    background:#ff3c3c;
    border:none;
    color:white;
    border-radius:10px;
    cursor:pointer;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="container">

<h1>Checkout</h1>

<form method="POST">

<div class="input-group">

<label>Payment Method</label>

<select
name="paymentMethod"
id="paymentMethod"
onchange="showPayment()"
>

<option value="UPI">UPI</option>
<option value="Card">Card</option>
<option value="COD">Cash On Delivery</option>

</select>

</div>

<div id="upiBox" class="input-group">

<label>UPI ID</label>

<input type="text">

</div>

<div id="cardBox" class="input-group hidden">

<label>Card Number</label>
<input type="text">

<label>Card Holder</label>
<input type="text">

<label>CVV</label>
<input type="password">

</div>

<div class="input-group">

<label>Delivery Address</label>

<textarea
name="address"
id="address"
required
></textarea>

</div>

<div class="input-group">

<label>Live Location</label>

<button
type="button"
onclick="getLocation()"
class="location-btn"
>
Get Live Location
</button>

<input
type="hidden"
name="location"
id="location"
>

<div class="map-box" id="mapBox">

<iframe id="mapFrame"></iframe>

</div>

</div>

<div class="input-group">

<label>Offers</label>

<div class="offer-box">

<div class="offer-title">
Available Offers
</div>

<select
name="offer"
id="offer"
onchange="applyOffer()"
>

<option value="">No Offer</option>

<option value="BURGER">
🍔 Free Classic Burger
</option>

<option value="30OFF">
🔥 30% Off
</option>

<option value="FREEDEL">
🚚 Free Delivery
</option>

</select>

<div class="small" id="offerMsg">
Select an offer
</div>

</div>

</div>

<div class="input-group">

<label>Price Summary</label>

<div class="price-box">

<p>
Items Total:
₹<span id="t">
<?php echo $total; ?>
</span>
</p>

<p>Delivery Fee: ₹40</p>

<p>Handling Fee: ₹10</p>

<p>
Discount:
₹<span id="d">0</span>
</p>

<hr style="border:1px solid #333">

<h2 style="color:#ff3c3c;">

Final:
₹<span id="f">
<?php echo $total_with_fees; ?>
</span>

</h2>

</div>

</div>

<button class="btn" type="submit">
Place Order
</button>

</form>

</div>

<script>

let base =
<?php echo $total_with_fees; ?>;

function applyOffer(){

    let offer =
    document.getElementById("offer").value;

    let discount = 0;

    let msg = "";

    if(offer === "BURGER"){
        discount = 120;
        msg = "Burger offer applied";
    }

    if(
        offer === "30OFF"
        &&
        base >= 699
    ){
        discount = base * 0.30;
        msg = "30% discount applied";
    }

    if(
        offer === "FREEDEL"
        &&
        base >= 499
    ){
        discount = 50;
        msg = "Free delivery applied";
    }

    document.getElementById("d")
    .innerText =
    discount.toFixed(0);

    document.getElementById("f")
    .innerText =
    (base - discount).toFixed(0);

    document.getElementById("offerMsg")
    .innerText = msg;
}

function showPayment(){

    let v =
    document.getElementById("paymentMethod")
    .value;

    document.getElementById("upiBox")
    .style.display =
    v=="UPI" ? "block" : "none";

    document.getElementById("cardBox")
    .style.display =
    v=="Card" ? "block" : "none";
}

function getLocation(){

navigator.geolocation.getCurrentPosition(

function(pos){

    let lat =
    pos.coords.latitude;

    let lon =
    pos.coords.longitude;

    document.getElementById("location")
    .value =
    "https://maps.google.com/?q="
    +
    lat
    +
    ","
    +
    lon;

    document.getElementById("mapBox")
    .style.display = "block";

    document.getElementById("mapFrame")
    .src =
    "https://maps.google.com/maps?q="
    +
    lat
    +
    ","
    +
    lon
    +
    "&z=15&output=embed";

    document.getElementById("address")
    .value =
    "Lat: "
    +
    lat
    +
    ", Long: "
    +
    lon;

},

function(){

    alert("Location access denied.");

}

);

}

</script>

</body>
</html>