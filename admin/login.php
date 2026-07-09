<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = mysqli_query($conn,"
        SELECT * FROM admin 
        WHERE username='$username' AND password='$password'
    ");

    if(mysqli_num_rows($q) == 1){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{background:#0b0b0b;color:white;display:flex;justify-content:center;align-items:center;height:100vh;font-family:Poppins}
.box{background:#1a1a1a;padding:30px;border-radius:15px;width:300px}
input,button{width:100%;padding:12px;margin-top:10px;border:none;border-radius:10px}
input{background:#222;color:white}
button{background:#ff3c3c;color:white}
</style>
</head>
<body>

<div class="box">
<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
<input name="username" placeholder="Username">
<input name="password" type="password" placeholder="Password">
<button name="login">Login</button>
</form>
</div>

</body>
</html>