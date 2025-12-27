<?php include('config/constants.php');?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pens & Quils</title>
    <link rel="icon" href="http://localhost/project/image/f_icon.jpg" type="image/jpg">
    <link rel="stylesheet" type="text/css" href="css/stationary.css">
    <link rel="stylesheet" type="text/css" href="css/user.css">
    <link rel="stylesheet" href="./icon/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

/* Change the header background to a solid color */
#header{
    display:flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 80px;
    background: #2c3e50; /* Solid dark blue-gray color */
    box-shadow: 0 5px 15px rgba(39, 0, 30, 0.06);
    position:initial;
    top: 0;
    left: 0;
    z-index: 1000;
}

/* Update navbar link colors to work with the solid background */
#navbar li a{
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    color: #ffffff; /* White text for better contrast */
    transition: 0.3s ease;
}

#navbar li a:hover,
#navbar li a.active{
    color: #e74c3c; /* Red accent color on hover */
    font-size:medium;
    font-weight: bold;
}

/* Update logo color */
li.logo a{
    text-decoration: none;
    color: #ffffff; /* White logo text */
    font-family: cursive;
}

/* Update user section colors */
#navbar li a.user-name,
#navbar li a.logout-btn {
    text-decoration: none;
    color: #ffffff; /* White text */
    position: static;
}

#navbar li a.logout-btn {
    background-color: #e74c3c; /* Red background for logout button */
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 14px;
    margin-left: 10px;
}

#navbar li a.logout-btn:hover {
    background-color: #c0392b; /* Darker red on hover */
}

/* Update search form styling */
.search-form button {
    background-color: #e74c3c; /* Red background for search button */
    color: white;
    border: none;
    border-radius: 5px;
    padding: 5px 10px;
    cursor: pointer;
}

.search-form button:hover {
    background-color: #c0392b; /* Darker red on hover */
}
    </style>
</head>
<body>
<section id="header">
        <li class="logo"><a href="#">Pens & Quils</a></li>
        <div>
            <ul id="navbar">
                <li><a href="http://localhost/project/stationary.php">Home</a></li>
                <li><a href="http://localhost/project/about.php">About Us</a></li>
                <li><a href="http://localhost/project/contact.php">Contact Us</a></li>
                <li><a href="http://localhost/project/cart1.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li><a href="http://localhost/project/order-history.php"><i class="fa-solid fa-clock-rotate-left"></i></a></li>
                 <!-- Search Form -->
                 <li>
                    <form action="search.php" method="GET" class="search-form">
                        <input type="text" name="search" placeholder="Search for products...">
                        <button type="submit"><i class="fa fa-search"></i></button>
                    </form>
                </li>
                <li>
                <?php if (isset($_SESSION['user_name'])): ?>
                    <a class="user-name"><i class="fa-solid fa-user"></i> <?php echo $_SESSION['user_name']; ?></a>
                    <a href="logout.php" class="logout-btn">Logout</a>
                <?php else: ?>
                    <a href="http://localhost/project/user.php"><i class="fa-solid fa-user"></i> Sign In</a>
                <?php endif; ?>
            </li>
            </ul>
        </div>
    </section>
</body>
</html>