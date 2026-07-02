<?php
// Update this path if your project folder changes.
define("BASE_URL", "http://localhost/CollegeProject/FoodHubNepal/");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodHub Nepal</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        nav{
            background:#ff6b35;
            padding:15px 30px;
        }

        nav ul{
            list-style:none;
            display:flex;
            justify-content:center;
            gap:30px;
        }

        nav ul li a{
            color:#fff;
            text-decoration:none;
            font-size:18px;
            font-weight:bold;
        }

        nav ul li a:hover{
            color:#ffe066;
        }
    </style>
</head>
<body>

<nav>
    <ul>
        <li><a href="<?php echo BASE_URL; ?>">Home</a></li>
        <li><a href="<?php echo BASE_URL; ?>categories.php">Categories</a></li>
        <li><a href="<?php echo BASE_URL; ?>foods.php">Foods</a></li>
        <li><a href="<?php echo BASE_URL; ?>about.php">About</a></li>
        <li><a href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
    </ul>
</nav>

</body>
</html>