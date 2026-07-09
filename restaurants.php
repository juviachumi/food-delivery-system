<?php
include "db.php";

$sql = "SELECT * FROM restaurants";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Restaurants</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#0b0b0b;
    color:white;
    padding:40px 20px;
}

/* HEADER */
h1{
    text-align:center;
    font-size:44px;
    margin-bottom:40px;
    font-weight:700;
}

h1 span{
    color:#ff3c3c;
}

/* GRID → 3 PER ROW */
.restaurant-container{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
    max-width:1100px;
    margin:auto;
}

/* RESPONSIVE */
@media(max-width:900px){
    .restaurant-container{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:600px){
    .restaurant-container{
        grid-template-columns:1fr;
    }
}

/* CARD */
.card-link{
    text-decoration:none;
    color:inherit;
}

.card{
    background:#151515;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
    transition:0.3s;
    position:relative;
    border:1px solid rgba(255,255,255,0.05);
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.6);
}

/* IMAGE */
.card img{
    width:100%;
    height:160px;
    object-fit:cover;
    transition:0.4s;
}

.card:hover img{
    transform:scale(1.05);
}

/* CONTENT */
.info{
    padding:15px;
}

.info h2{
    font-size:18px;
    margin-bottom:5px;
}

.info p{
    font-size:13px;
    color:#bdbdbd;
    height:35px;
    overflow:hidden;
}

/* META */
.meta{
    display:flex;
    justify-content:space-between;
    font-size:12px;
    margin-top:10px;
    color:#9f9f9f;
}

.open{
    color:#00e676;
    font-weight:600;
}

/* BADGE */
.rating{
    position:absolute;
    top:10px;
    right:10px;
    background:rgba(0,0,0,0.7);
    color:#ffd700;
    padding:5px 8px;
    font-size:11px;
    border-radius:12px;
}

</style>
</head>

<body>

<h1>Popular <span>Restaurants</span></h1>

<div class="restaurant-container">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<a class="card-link" href="restaurant_menu.php?rid=<?php echo $row['id']; ?>">
    
    <div class="card">

        <!-- FIX IMAGE HANDLING -->
        <img 
            src="<?php echo htmlspecialchars($row['image']); ?>" 
            onerror="this.src='https://via.placeholder.com/400x300?text=No+Image';"
        >

        <div class="rating">
            ⭐ <?php echo $row['rating'] ?? '4.0'; ?>
        </div>

        <div class="info">

            <h2><?php echo htmlspecialchars($row['name']); ?></h2>

            <p><?php echo htmlspecialchars($row['location']); ?></p>

            <div class="meta">
                <span class="open">● Open</span>
                <span><?php echo $row['delivery_time'] ?? '25-30 min'; ?></span>
            </div>

        </div>

    </div>

</a>

<?php } ?>

</div>

</body>
</html>