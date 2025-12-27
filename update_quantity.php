<?php
include('config/constants.php');
session_start();

if (isset($_POST['cart_id']) && isset($_POST['quantity'])) {
    $cart_id = $_POST['cart_id'];
    $quantity = $_POST['quantity'];

    // Fetch the product ID from the cart
    $cart_sql = "SELECT product_id, quantity FROM tbl_cart WHERE id='$cart_id'";
    $cart_res = mysqli_query($conn, $cart_sql);
    $cart_row = mysqli_fetch_assoc($cart_res);
    $product_id = $cart_row['product_id'];
    $current_quantity = $cart_row['quantity'];

    // Fetch the current stock of the product
    $stock_sql = "SELECT stock FROM tbl_product WHERE id='$product_id'";
    $stock_res = mysqli_query($conn, $stock_sql);
    $stock_row = mysqli_fetch_assoc($stock_res);
    $current_stock = $stock_row['stock'];

    if ($quantity > 0 && $quantity <= $current_stock + $current_quantity) {
        // Update quantity in the cart
        $update_cart_sql = "UPDATE tbl_cart SET quantity='$quantity' WHERE id='$cart_id'";
        mysqli_query($conn, $update_cart_sql);

        // Update stock
        $new_stock = $current_stock + $current_quantity - $quantity;
        $update_stock_sql = "UPDATE tbl_product SET stock='$new_stock' WHERE id='$product_id'";
        mysqli_query($conn, $update_stock_sql);

        // Redirect to cart
        header('Location: cart1.php');
    } else {
        // Out of stock
        $_SESSION['out_of_stock'] = "<div class='error'>Product is out of stock.</div>";
        header('Location: cart1.php');
    }
} else {
    header('Location: cart1.php');
}
?>
