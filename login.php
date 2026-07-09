<?php

session_start();

include "db.php";

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users
            WHERE phone='$phone'
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if($result && mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        $_SESSION['loggedin'] = true;

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['phone'] = $user['phone'];

        // REDIRECT AFTER LOGIN
        if(isset($_SESSION['redirect_after_login'])){

            $redirect = $_SESSION['redirect_after_login'];

            unset($_SESSION['redirect_after_login']);

            header("Location: $redirect");

        } else {

            header("Location: menu.php");
        }

        exit();

    } else {

        $error = "Invalid phone number or password";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Juvels Login</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:30px;

    background:
    linear-gradient(rgba(0,0,0,0.65),rgba(0,0,0,0.65)),
    url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1600&auto=format&fit=crop');

    background-size:cover;

    background-position:center;

    background-repeat:no-repeat;
}

/* MAIN CARD */

.phone-ui{

    width:420px;

    background:rgba(15,15,15,0.96);

    border-radius:36px;

    padding:55px 40px;

    position:relative;

    overflow:hidden;

    border:1px solid rgba(255,255,255,0.06);

    box-shadow:
    0 20px 60px rgba(0,0,0,0.55);

    backdrop-filter:blur(12px);
}

/* SUBTLE TOP LINE */

.phone-ui::before{

    content:"";

    position:absolute;

    top:0;
    left:0;

    width:100%;
    height:4px;

    background:#ff3c3c;
}

/* LOGO */

.logo{

    text-align:center;

    font-size:42px;

    font-weight:700;

    color:white;

    margin-bottom:60px;

    letter-spacing:1px;
}

.logo span{
    color:#ff3c3c;
}

/* BACK BUTTON */

.back-btn{

    position:absolute;

    top:30px;
    left:30px;

    color:#bdbdbd;

    font-size:18px;

    text-decoration:none;

    transition:0.3s;
}

.back-btn:hover{
    color:white;
}

/* HEADING */

h1{

    font-size:40px;

    color:white;

    margin-bottom:12px;

    font-weight:700;

    text-align:center;
}

.subtext{

    text-align:center;

    color:#9f9f9f;

    font-size:15px;

    margin-bottom:40px;
}

.subtext a{

    color:#ff4d4d;

    text-decoration:none;

    font-weight:600;
}

/* INPUT BOX */

.input-box{

    width:100%;

    background:#1a1a1a;

    border:1px solid rgba(255,255,255,0.06);

    border-radius:18px;

    padding:18px 20px;

    margin-bottom:22px;

    display:flex;

    align-items:center;

    transition:0.3s;
}

.input-box:hover{

    border-color:rgba(255,60,60,0.4);
}

.input-box i{

    color:#7d7d7d;

    margin-right:14px;

    font-size:15px;
}

.input-box input{

    width:100%;

    background:transparent;

    border:none;

    outline:none;

    color:white;

    font-size:15px;
}

.input-box input::placeholder{
    color:#707070;
}

/* BUTTON */

.button-box{

    margin-top:35px;
}

.button-box button{

    width:100%;

    border:none;

    background:#ff3c3c;

    color:white;

    padding:17px;

    border-radius:18px;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    transition:0.3s;
}

.button-box button:hover{

    background:#ff2222;

    transform:translateY(-2px);
}

/* ERROR */

.error{

    background:rgba(255,60,60,0.1);

    border:1px solid rgba(146, 70, 12, 0.2);

    color:#ff8b8b;

    padding:15px;

    border-radius:16px;

    margin-bottom:24px;

    text-align:center;

    font-size:14px;
}

.logo{
    opacity:0;
    animation:fadeIn 0.6s ease 0.3s forwards;
}

@keyframes fadeIn{
    to{
        opacity:1;
    }
}
/* FOOTER */

.footer-text{

    margin-top:35px;

    text-align:center;

    color:#777;

    font-size:13px;
}

/* MOBILE */

@media(max-width:500px){

    .phone-ui{

        width:100%;

        padding:50px 28px;

        border-radius:28px;
    }

    h1{
        font-size:34px;
    }
}

</style>

</head>

<body>

<div class="phone-ui">

    <a href="index.php" class="back-btn">

        <i class="fa-solid fa-arrow-left"></i>

    </a>

    <div class="logo">

        ju<span>vels.</span>

    </div>

    <h1>Welcome Back</h1>

    <p class="subtext">

        

        <br>

        Don’t have an account?

        <a href="signup.php">Create one</a>

    </p>

    <?php

    if($error != ""){

        echo "<div class='error'>$error</div>";
    }

    ?>

    <form method="POST">

        <div class="input-box">

            <i class="fa-solid fa-phone"></i>

            <input
            type="text"
            name="phone"
            placeholder="Phone Number"
            maxlength="10"
            required>

        </div>

        <div class="input-box">

            <i class="fa-solid fa-lock"></i>

            <input
            type="password"
            name="password"
            placeholder="Password"
            required>

        </div>

        <div class="button-box">

            <button type="submit">

                Login

            </button>

        </div>

    </form>

    <div class="footer-text">

        All rights reserved.

    </div>

</div>

</body>
</html>