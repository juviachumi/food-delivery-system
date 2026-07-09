<!DOCTYPE html>
<html>
<head>
    <title>Latest Offers</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            min-height:100vh;
            background:
            linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.55)),
            url('https://media.istockphoto.com/id/1318677547/vector/color-lo-fi-grain-gradient-texture-earthy-tones-gradient-background-spray-paint-brush.jpg?s=612x612&w=0&k=20&c=esREKJd3tMbOODec7H0cnrKfVg1bsmX4Kr5xy_7Mj84=');
            background-size:cover;
            background-position:center;
            background-attachment:fixed;

            display:flex;
            justify-content:center;
            align-items:center;

            padding:60px 20px;
        }

        .container{
            width:100%;
            max-width:1200px;
        }

        /* TITLE */
        .title{
            text-align:center;
            font-size:54px;
            color:white;
            margin-bottom:60px;
            font-weight:700;
            letter-spacing:1px;
        }

        .title span{
            color:black;
        }

        /* GRID */
        .offers-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:35px;
        }

        /* CARD */
        .offer-card{
            position:relative;
            height:420px;

            border-radius:28px;
            overflow:hidden;

            box-shadow:0 20px 50px rgba(0,0,0,0.45);

            transition:0.4s;

            cursor:pointer;
        }

        .offer-card:hover{
            transform:translateY(-12px) scale(1.03);
        }

        /* IMAGE */
        .offer-card img{
            width:100%;
            height:100%;
            object-fit:cover;
            filter:brightness(0.75);
            transition:0.4s;
        }

        .offer-card:hover img{
            transform:scale(1.08);
            filter:brightness(0.6);
        }

        /* DARK OVERLAY */
        .overlay{
            position:absolute;
            bottom:0;
            left:0;
            width:100%;
            padding:25px;

            background:linear-gradient(to top,rgba(0,0,0,0.9),transparent);
        }

        /* BADGE */
        .badge{
            position:absolute;
            top:20px;
            left:20px;

            background:#ff3c3c;
            color:white;

            padding:8px 18px;
            border-radius:30px;

            font-size:13px;
            font-weight:600;

            box-shadow:0 10px 25px rgba(255,60,60,0.4);
        }

        /* TITLE */
        .offer-title{
            font-size:26px;
            color:white;
            font-weight:700;
            margin-bottom:8px;
        }

        /* TEXT */
        .offer-text{
            color:#cfcfcf;
            font-size:15px;
            line-height:1.6;
            margin-bottom:15px;
        }

        /* BUTTON */
        .offer-btn{
            display:inline-block;
            padding:10px 20px;

            background:#ff3c3c;
            color:white;

            border-radius:25px;

            text-decoration:none;
            font-weight:600;

            transition:0.3s;
        }

        .offer-btn:hover{
            background:#ff1f1f;
        }

    </style>
</head>

<body>

<div class="container">

    <h1 class="title">
        Latest <span>Offers</span>
    </h1>

    <div class="offers-grid">

        <!-- CARD 1 -->
        <div class="offer-card">

            <img src="https://cdn.pixabay.com/photo/2022/07/15/18/16/beef-burger-7323692_640.jpg">
            <div class="badge">HOT DEAL</div>

            <div class="overlay">
                <div class="offer-title" OFF>Free Classic Burger</div>
                <div class="offer-text">
                    Get a free Classic burger on your first order.
                </div>
                <a href="#" class="offer-btn">Claim Now</a>
            </div>

        </div>

        <!-- CARD 2 -->
        <div class="offer-card">

            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?q=80&w=1600&auto=format&fit=crop">

            <div class="badge">LIMITED</div>

            <div class="overlay">
                <div class="offer-title">30% Off</div>
                <div class="offer-text">
                    30% discount on orders above ₹699.
                </div>
                <a href="#" class="offer-btn">Order Now</a>
            </div>

        </div>

        <!-- CARD 3 -->
        <div class="offer-card">

            <img src="https://static.vecteezy.com/system/resources/previews/030/624/145/non_2x/capture-the-excitement-and-energy-of-food-delivery-free-photo.jpg">
            <div class="badge">FREE DELIVERY</div>

            <div class="overlay">
                <div class="offer-title">No Delivery Fee</div>
                <div class="offer-text">
                    Enjoy free delivery on all orders above ₹499 anywhere in your city.
                </div>
                <a href="#" class="offer-btn">Explore</a>
            </div>

        </div>

    </div>

</div>

</body>
</html>