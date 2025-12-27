<?php include('header.php'); ?>
<html>
<body>
    <section id="search-results" class="section-p1">
        <?php
        // get the search keyword
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        ?>
        <h3>Search Results for "<?php echo $search; ?>"</h3>
        <div class="pro-container">
            <?php
            // getting furniture from database based on search keyword
            $sql = "SELECT * FROM tbl_product WHERE (title LIKE '%$search%' OR description LIKE '%$search%') AND stock > 0";
            // execute the query
            $res = mysqli_query($conn, $sql);
            // count rows
            $count = mysqli_num_rows($res);
            // check whether stationary available or not
            if ($count > 0) {
                // stationary available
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
                        if ($image_name == "") {
                            // image not available
                            echo "<div class='error'>Image Not Available.</div>";
                        } else {
                            // image available
                        ?>
                            <img src="http://localhost/project/image/<?php echo $image_name ?>" alt="">
                        <?php
                        }
                        ?>
                        <h5><?php echo $title; ?></h5>
                        <h6 style="font-size: 14px; color: black;"><?php echo $description; ?></h6>
                        <h4><?php echo 'Rs ' . $price; ?></h4>
                        <a href="#" onclick="addToCart(<?php echo $id; ?>)"><i id="cart" class="fa-solid fa-cart-shopping "></i></a>
                    </div>
            <?php
                }
            } else {
                // furniture not available
                echo "<div class='error'>No products found.</div>";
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
                // Redirect to add_to_cart.php to add the item to the cart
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
