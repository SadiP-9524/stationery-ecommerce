<?php
include('header.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: signin.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT tbl_cart.*, tbl_product.title, tbl_product.price, tbl_product.image_name, tbl_product.stock FROM tbl_cart
        JOIN tbl_product ON tbl_cart.product_id = tbl_product.id WHERE tbl_cart.user_id = '$user_id'";
$res = mysqli_query($conn, $sql);

// Fetch user details from the database (already present)
$user_sql = "SELECT * FROM tbl_users WHERE id='$user_id'";
$user_res = mysqli_query($conn, $user_sql);
$user_row = mysqli_fetch_assoc($user_res);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
</head>
<body>
<section id="cart">
    <h3>Your Cart</h3>

    <?php
    if (isset($_SESSION['out_of_stock'])) {
        echo "<div class='error'>" . $_SESSION['out_of_stock'] . "</div>"; 
        unset($_SESSION['out_of_stock']);
    }
    if (isset($_SESSION['item_exists'])) {
        echo "<div class='error'>" . $_SESSION['item_exists'] . "</div>"; 
        unset($_SESSION['item_exists']);
    }
    ?>

    <table>
        <thead>
            <tr>
                <td>SN</td>
                <td>Image</td>
                <td>Product</td>
                <td>Price</td>
                <td>Quantity</td>
                <td>Total</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            <?php
            $grand_total = 0; 
            if (mysqli_num_rows($res) > 0) {
                $sn = 1;
               
                mysqli_data_seek($res, 0); 
                while ($row = mysqli_fetch_assoc($res)) {
                    $cart_id = $row['id'];
                    $product_title = $row['title'];
                    $product_price = $row['price'];
                    $product_image = $row['image_name'];
                    $quantity = $row['quantity'];
                    $item_total = $product_price * $quantity; 
                    $grand_total += $item_total; 
            ?>
            <tr>
                <td><?php echo $sn++; ?></td>
                <td><img src="http://localhost/project/image/<?php echo $product_image; ?>" alt=""></td>
                <td><?php echo $product_title; ?></td>
                <td><?php echo 'Rs ' . $product_price; ?></td>
                <td><?php echo $quantity; ?></td>
                <td><?php echo 'Rs ' . $item_total; ?></td>
                <td class="action-buttons">
                    <form method="POST" action="update_quantity.php">
                        <input type="hidden" name="cart_id" value="<?php echo $cart_id; ?>">
                        <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>"> <input type="hidden" name="quantity" value="<?php echo $quantity + 1; ?>">
                        <button type="submit">+</button>
                    </form>
                    <form method="POST" action="<?php echo $quantity > 1 ? 'update_quantity.php' : 'remove_from_cart.php'; ?>">
                        <input type="hidden" name="cart_id" value="<?php echo $cart_id; ?>">
                        <input type="hidden" name="quantity" value="<?php echo max(0, $quantity - 1);?>">
                        <button type="submit">-</button>
                    </form>
                </td>
            </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='7' class='error'>Your cart is empty.</td></tr>";
            }
            ?>
        </tbody>
        <?php if (mysqli_num_rows($res) > 0) { ?>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align: right;">Grand Total</td>
                <td><?php echo 'Rs ' . $grand_total; ?></td>
                <td></td>
            </tr>
        </tfoot>
        <?php } ?>
    </table>

    <?php if (mysqli_num_rows($res) > 0) { ?>
    <form method="POST" action="process_payment.php">
        <input type="hidden" name="total_amount" value="<?php echo $grand_total; ?>">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
        <input type="submit" value="Proceed to Payment (eSewa)" class="btn">
    </form>
    <?php } ?>

</section>
</body>
</html>
<?php include('footer.php'); ?>