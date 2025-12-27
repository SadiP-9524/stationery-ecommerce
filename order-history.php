<?php
include('header.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: signin.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM tbl_order WHERE user_id = '$user_id' ORDER BY order_date DESC";
$res = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        nav {
            text-align: center;
            margin-bottom: 20px;
        }
        nav ul {
            list-style-type: none;
            padding: 0;
        }
        nav ul li {
            display: inline;
            margin-right: 20px;
        }
        nav ul li a {
            text-decoration: none;
            color:rgb(109, 3, 141);
            font-size: 18px;
        }
        nav ul li a:hover {
            text-decoration: underline;
        }
        .order-history {
            max-width: 800px;
            margin: 0 auto;
        }
        .order-history h3 {
            text-align: center;
            font-size: 28px;
            color:rgb(109, 3, 141);
            margin-bottom: 20px;
        }
        .order {
            background-color: #f2f2f2;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .order p {
            margin: 10px 0;
        }
        .order-status {
            font-weight: bold;
            color:rgb(109, 3, 141);
        }
    </style>
</head>
<body>

<div class="order-history">
    <h3>Your Order History</h3>
    <?php
    if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            $order_id = $row['id'];
            $product_name = $row['product_name'];
            $price = $row['price'];
            $qty = $row['qty'];
            $total = $row['total'];
            $order_date = $row['order_date'];
            $status = ucfirst($row['status']); // Capitalize the first letter of the status
    ?>
    <div class="order">
        <p><strong>Order ID:</strong> <?php echo $order_id; ?></p>
        <p><strong>Product:</strong> <?php echo $product_name; ?></p>
        <p><strong>Price:</strong> Rs <?php echo $price; ?></p>
        <p><strong>Quantity:</strong> <?php echo $qty; ?></p>
        <p><strong>Total:</strong> Rs <?php echo $total; ?></p>
        <p><strong>Order Date:</strong> <?php echo $order_date; ?></p>
        <p class="order-status"><strong>Status:</strong> <?php echo $status; ?></p>
    </div>
    <?php
        }
    } else {
        echo "<p>You have no orders.</p>";
    }
    ?>
</div>
</body>
</html>
<?php include('footer.php'); ?>
