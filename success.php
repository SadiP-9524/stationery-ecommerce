<?php
include('header.php'); // Include your header for session and DB connection
require_once 'functions.php'; // Include for signature, though not directly used here

if (!isset($_GET['data'])) {
    die("No data received from eSewa.");
}

$decodedData = json_decode(base64_decode($_GET['data']), true);

if (!$decodedData || !isset($decodedData['status'], $decodedData['transaction_uuid'], $decodedData['total_amount'], $decodedData['product_code'])) {
    die("Missing required parameters from eSewa.");
}

$status           = $decodedData['status'];
$transaction_uuid = $decodedData['transaction_uuid'];
$total_amount     = $decodedData['total_amount'];
$product_code     = $decodedData['product_code'];
$transaction_code = $decodedData['transaction_code'] ?? ''; // eSewa transaction code

// Retrieve data from session which was set in process_payment.php
if (!isset($_SESSION['current_transaction']) ||
    $_SESSION['current_transaction']['transaction_uuid'] !== $transaction_uuid ||
    $_SESSION['current_transaction']['total_amount'] != $total_amount ||
    $_SESSION['current_transaction']['product_code'] !== $product_code) {
    // This is a critical check to prevent malicious attempts or mismatched transactions
    die("Session data mismatch or missing for this transaction.");
}

$session_user_id = $_SESSION['current_transaction']['user_id'];

// Verification URL for eSewa
$verificationUrl = "https://rc.esewa.com.np/api/epay/transaction/status/?" . http_build_query([
    'product_code'     => $product_code,
    'total_amount'     => $total_amount,
    'transaction_uuid' => $transaction_uuid
]);

$curl = curl_init($verificationUrl);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
curl_close($curl);

$responseData = json_decode($response, true);

if (isset($responseData['status']) && $responseData['status'] === 'COMPLETE') {
    // Payment verified successfully! Now, place the order in your database.

    // Get cart items for the user
    $cart_sql = "SELECT tbl_cart.*, tbl_product.title, tbl_product.price FROM tbl_cart
                 JOIN tbl_product ON tbl_cart.product_id = tbl_product.id
                 WHERE tbl_cart.user_id = '$session_user_id'";
    $cart_res = mysqli_query($conn, $cart_sql);

    // Fetch user details for order (customer_name, contact, email, address)
    $user_sql = "SELECT * FROM tbl_users WHERE id='$session_user_id'";
    $user_res = mysqli_query($conn, $user_sql);
    $user_row = mysqli_fetch_assoc($user_res);

    $order_ids = array();
    $total_items_ordered = 0;
    $total_price_ordered = 0; // This should ideally match $total_amount from eSewa

    if (mysqli_num_rows($cart_res) > 0 && $user_row) {
        while ($row = mysqli_fetch_assoc($cart_res)) {
            $product_name = mysqli_real_escape_string($conn, $row['title']);
            $price = $row['price'];
            $qty = $row['quantity'];
            $total_item_price = $price * $qty; // Total for this specific item

            $customer_name = mysqli_real_escape_string($conn, $user_row['name']);
            $customer_contact = mysqli_real_escape_string($conn, $user_row['phone']);
            $customer_email = mysqli_real_escape_string($conn, $user_row['email']);
            $customer_address = mysqli_real_escape_string($conn, $user_row['address']);

            // Insert order details into tbl_order
            $order_insert_sql = "INSERT INTO tbl_order (user_id, product_name, price, qty, total, order_date, status, customer_name, customer_contact, customer_email, customer_address, transaction_uuid, transaction_code)
                                 VALUES ('$session_user_id', '$product_name', '$price', '$qty', '$total_item_price', NOW(), 'Ordered', '$customer_name', '$customer_contact', '$customer_email', '$customer_address', '$transaction_uuid', '$transaction_code')";

            if (mysqli_query($conn, $order_insert_sql)) {
                $order_ids[] = mysqli_insert_id($conn);
                $total_items_ordered += $qty;
                $total_price_ordered += $total_item_price;

                // Update stock in tbl_product (if you have a stock column)
                // Assuming 'stock' column in tbl_product
                $product_id_to_update = $row['product_id'];
                $update_stock_sql = "UPDATE tbl_product SET stock = stock - $qty WHERE id = '$product_id_to_update'";
                mysqli_query($conn, $update_stock_sql); // Error handling for this query can be added
            } else {
                // Log error if order insertion fails
                error_log("Error inserting order: " . mysqli_error($conn));
            }
        }

        // Clear the cart after placing the order
        $clear_cart_sql = "DELETE FROM tbl_cart WHERE user_id='$session_user_id'";
        mysqli_query($conn, $clear_cart_sql);

        // Clear the session transaction data
        unset($_SESSION['current_transaction']);

        // Redirect to the thank you page or order confirmation page
        header('Location: order-confirmation.php?order_ids=' . implode(',', $order_ids) . '&total_items=' . $total_items_ordered . '&total_price=' . $total_price_ordered . '&transaction_uuid=' . $transaction_uuid);
        exit;

    } else {
        // Handle case where cart is empty or user details not found after successful payment
        // This might indicate an issue, or user cleared cart before payment verification
        error_log("eSewa success but cart is empty or user not found for user_id: " . $session_user_id);
        // You might want to redirect to a generic error page or home
        header('Location: stationary.php?message=order_processing_issue');
        exit;
    }

} else {
    // Payment verification failed
    $errorDetail = $responseData['detail'] ?? 'Verification Failed.';
    // Redirect back to cart or a failure page with an appropriate message
    header('Location: cart1.php?message=payment_failed&detail=' . urlencode($errorDetail));
    exit;
}
?>