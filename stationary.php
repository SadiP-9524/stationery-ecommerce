<?php include('header.php'); ?>
<html>
    <head>
        <style>
            #main1{
                background-image: url("/project/image/0.png"); 
                height: 60vh;
                width: 100%;
                background-size: contain;
                background-position: top 20% right 10% ;
                background-repeat: no-repeat;
                background-color:white ;
                padding: 0 80px;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                justify-content: center;
            }
            #main1 h2{
                color: rgb(190, 96, 9);
            }
            #main1 button{
                font-weight: bolder;
                font-size: 15px;
                width: auto;
                height: auto;
                padding: 1%;
                color: rgb(255, 255, 255);
                background:rgb(0, 0, 0);
            }
            #product1{
                text-align: center;
            }
            #product1 .pro-container, #search-results .pro-container{
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 10px; 
                padding-top: 20px;
            }
            #product1 .pro, #search-results .pro{
                width: 100%; 
                padding: 10px 12px;
                border: 1px solid #cce7d0;
                border-radius: 25px;
                box-shadow: 5px 5px 7px #cce3e7;
                transition: 0.2s ease;
                position: relative;
            }
            #product1 .pro:hover, #search-results .pro:hover{
                box-shadow: 5px 5px 7px #a8c1c6 ;
            }
            #product1 .pro img, #search-results .pro img{
                width: 100%;
                height: 200px; /* Fixed height instead of percentage */
                border-radius: 20px;
                object-fit: cover; /* Ensures proper image scaling */
            }
            #product1 .pro, #search-results .pro{
                text-align:left;
            }
            #product1 .pro h5, #search-results .pro h5{
                padding-top: 7px;
                font-size: 16px;
            }
            #product1 .pro h6, #search-results .pro h6{
                font-size: 12px;
                color: black;
            }
            #product1 .pro h4, #search-results .pro h4{
                padding-top: 7px;
                font-size: 15px;
                font-weight: 700;
                color: #f5f1f2;
            }
            #product1 .pro #cart, #search-results .pro #cart{
                width: 50px;
                height: 40px;
                line-height: 40px;
                border-radius: 50px;
                background-color: #e46e0d;
                text-align: center;
                position: absolute;
                bottom: 10px;
                right: 10px;
                color: #70868f;
            }
            /* Error message styling */
            .error {
                color: red;
                text-align: center;
                padding: 10px;
                background-color: #ffe6e6;
                border: 1px solid #ff0000;
                border-radius: 5px;
                margin: 10px 0;
            }
        </style>
    </head>
<body>
    <section id="main1">
        <br><br>
        <h2>Get your </h2>
        <h2 style="color: rgb(197, 82, 6);"> Favourite</h2>
        <h2>Stationary</h2> <br><br>
        <button>SHOP NOW</button>
    </section>

    <!-- displaying message of cart -->
    <?php
        if (isset($_GET['message']) && $_GET['message'] == 'exists') {
            echo "<div class='error'>Your item has already been placed in the cart.</div>";
        } elseif (isset($_GET['message']) && $_GET['message'] == 'error') {
            echo "<div class='error'>Failed to add item to cart. Please try again.</div>";
        }
        if (isset($_SESSION['item_exists'])) {
            echo $_SESSION['item_exists'];
            unset($_SESSION['item_exists']);
        }
    ?>

    <section id="product1" class="section-p1">
        <h3>Featured Collections</h3>
        <br>
        <br>
        
        <div class="pro-container">
            <?php
            // getting furniture from database 
            // sql query
            $sql ="SELECT * FROM tbl_product WHERE stock > 0 ";
            // execute the query
            $res = mysqli_query($conn, $sql);
            // count rows
            $count = mysqli_num_rows($res);
            // check whether furniture available or not
            if ($count > 0) {
                // furniture available
                while ($row = mysqli_fetch_assoc($res)) {
                    // get all the values
                    $id = $row['id'];
                    $title = $row['title'];
                    $price = $row['price'];
                    $description = $row['description'];
                    $image_name = $row['image_name'];
            ?>
                    <div class="pro">
                        <?php
                        // check whether image is available or not
                        if ($image_name == "" || $image_name == null) {
                            // image not available
                            echo "<div class='error'>Image Not Available.</div>";
                        } else {
                            // image available - construct the correct path
                            $image_path = "image/" . $image_name;
                            
                            // Debug output (remove in production)
                            echo "<!-- Debug: Looking for image at: " . $image_path . " -->";
                            
                            // Check if file exists
                            if (file_exists($image_path)) {
                                echo "<!-- Debug: File exists -->";
                        ?>
                            <img src="<?php echo $image_path; ?>" 
                                 alt="<?php echo htmlspecialchars($title); ?>" 
                                 onerror="console.log('Image failed to load: <?php echo $image_path; ?>'); this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <div class='error' style='display:none;'>Image failed to load: <?php echo $image_name; ?></div>
                        <?php
                            } else {
                                echo "<div class='error'>Image file not found: " . $image_name . " (Looking in: " . $image_path . ")</div>";
                                echo "<!-- Debug: File does not exist at: " . realpath('.') . "/" . $image_path . " -->";
                            }
                        }
                        ?>
                        <h5><?php echo htmlspecialchars($title); ?></h5>
                        <h6 style="font-size: 14px; color: black;"><?php echo htmlspecialchars($description); ?></h6>
                        <h4><?php echo 'Rs ' . number_format($price, 2); ?></h4>
                        <a href="add_to_cart.php?product_id=<?php echo $id; ?>"><i id="cart" class="fa-solid fa-cart-shopping "></i></a>
                    </div>
            <?php
                }
            } else {
                // furniture not available
                echo "<div class='error'>Stationary not Available</div>";
            }
            ?>
        </div>
    </section>

    <script>
        function isLoggedIn() {
            // Check if the user session exists 
            return <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
        }

        function addToCart(productId) {
            if (isLoggedIn()) {
                // Redirect to add_to_cart.php to add the item to the cart with quantity 1
                window.location.href = "add_to_cart.php?product_id=" + productId;
            } else {
                // Redirect to the sign-in or register page
                alert("Please sign in or register to add items to your cart.");
                window.location.href = "signin.php";
            }
        }
    </script>
</body>
</html>
<?php include('footer.php'); ?>