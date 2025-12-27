<?php
include('config/constants.php');
session_start();

if (isset($_POST['cart_id'])) {
    $cart_id = $_POST['cart_id'];

    // Fetch the product ID and quantity from the cart
    $cart_sql = "SELECT product_id, quantity FROM tbl_cart WHERE id='$cart_id'";
    $cart_res = mysqli_query($conn, $cart_sql);
    $cart_row = mysqli_fetch_assoc($cart_res);
    $product_id = $cart_row['product_id'];
    $quantity = $cart_row['quantity'];

    // Fetch the current stock of the product
    $stock_sql = "SELECT stock FROM tbl_product WHERE id='$product_id'";
    $stock_res = mysqli_query($conn, $stock_sql);
    $stock_row = mysqli_fetch_assoc($stock_res);
    $current_stock = $stock_row['stock'];

    // Update stock
    $new_stock = $current_stock + $quantity;
    $update_stock_sql = "UPDATE tbl_product SET stock='$new_stock' WHERE id='$product_id'";
    mysqli_query($conn, $update_stock_sql);

    // Remove the item from the cart
    $sql = "DELETE FROM tbl_cart WHERE id='$cart_id'";
    mysqli_query($conn, $sql);

    // Redirect to the cart page
    header('Location: cart1.php');
} else {
    header('Location: cart1.php');
}
?>
