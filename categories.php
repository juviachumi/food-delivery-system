<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>

    <style>

        body{
            font-family:Arial;
            background:#fff5f0;
            text-align:center;
            padding:50px;
        }

        h1{
            color:red;
            margin-bottom:40px;
        }

        .categories{
            display:flex;
            justify-content:center;
            gap:30px;
            flex-wrap:wrap;
        }

        .box{
            background:white;
            padding:40px;
            width:200px;
            border-radius:20px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            font-size:24px;
            font-weight:bold;
        }

    </style>

</head>

<body>

<h1>Food Categories</h1>

<div class="categories">

    <div class="box">🍕 Pizza</div>

    <div class="box">🍔 Burgers</div>

    <div class="box">🥗 Healthy</div>

    <div class="box">🍜 Noodles</div>

</div>

</body>
</html>