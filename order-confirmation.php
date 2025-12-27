<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
        }
        .confirmation-message {
            font-size: 24px;
            color:rgb(109, 3, 141);
        }
        .receipt {
            background-color: #f2f2f2;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            text-align: left;
            margin-top: 20px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .receipt p {
            margin: 0 0 10px;
        }
        .home-link {
            font-size: 18px;
            color:rgb(109, 3, 141);
            text-decoration: none;
            display: block;
            margin-top: 20px;
        }
        .home-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="confirmation-message">
        Your order has been placed successfully!
    </div>

    <?php
    // Split the order details
    $order_ids = explode(',', $_GET['order_ids']);
    $total_items = $_GET['total_items'];
    $total_price = $_GET['total_price'];
    $transaction_uuid = $_GET['transaction_uuid'] ?? 'N/A'; // Get transaction UUID
    ?>

    <div class="receipt">
        <p><strong>Order ID(s):</strong> <?php echo htmlspecialchars($_GET['order_ids']); ?></p>
        <p><strong>Date Issued:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
        <p><strong>Total Items:</strong> <?php echo htmlspecialchars($total_items); ?></p>
        <p><strong>Total Price:</strong> Rs <?php echo htmlspecialchars($total_price); ?></p>
        <p><strong>eSewa Transaction UUID:</strong> <?php echo htmlspecialchars($transaction_uuid); ?></p>
    </div>
    <br>

    <a href="stationary.php" class="home-link">Return to Home</a>
</body>
</html>