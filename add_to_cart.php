<?php
include('config/constants.php');
session_start();

if (isset($_GET['product_id']) && isset($_SESSION['user_id'])) {
    $product_id = $_GET['product_id'];
    $user_id = $_SESSION['user_id'];

    // Check if the item is already in the cart
    $cart_check_sql = "SELECT * FROM tbl_cart WHERE user_id='$user_id' AND product_id='$product_id'";
    $cart_check_res = mysqli_query($conn, $cart_check_sql);
    
    if (mysqli_num_rows($cart_check_res) > 0) {
        // Item is already in the cart
        $_SESSION['item_exists'] = "<div class='error'>Item already selected in the cart.</div>";
        header('Location: stationary.php');
    } else {
        // Check the stock of the product
        $stock_sql = "SELECT stock FROM tbl_product WHERE id='$product_id'";
        $stock_res = mysqli_query($conn, $stock_sql);
        $stock_row = mysqli_fetch_assoc($stock_res);
        $current_stock = $stock_row['stock'];

        if ($current_stock > 0) {
            // Subtract stock and add to cart
            $new_stock = $current_stock - 1;
            $update_stock_sql = "UPDATE tbl_product SET stock='$new_stock' WHERE id='$product_id'";
            mysqli_query($conn, $update_stock_sql);

            $sql = "INSERT INTO tbl_cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)";
            mysqli_query($conn, $sql);
            header('Location: cart1.php');
        } else {
            // Out of stock
            $_SESSION['out_of_stock'] = "<div class='error'>Product is out of stock.</div>";
            header('Location: stationary.php');
        }
    }
} else {
    header('Location: signin.php');
}
?>
