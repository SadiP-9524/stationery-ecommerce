<?php
include('header.php'); // Include your header for session and DB connection
require_once 'functions.php'; // Include the eSewa signature function

if (!isset($_SESSION['user_id'])) {
    header('Location: signin.php');
    exit;
}

if (!isset($_POST['total_amount']) || !is_numeric($_POST['total_amount']) || $_POST['total_amount'] <= 0) {
    die("Invalid total amount for payment.");
}

$user_id = $_SESSION['user_id'];
$total_amount = $_POST['total_amount']; // This is your grand total from cart1.php

// eSewa specific parameters
// In a real application, product_code might be dynamic based on your service/business
$product_code = 'EPAYTEST'; // Use EPAYTEST for testing, replace with your actual product code in production
$secret_key = '8gBm/:&EnhH.1/q'; // Use the secret key provided by eSewa for your product code
$transaction_uuid = uniqid('ORDER_'); // Unique ID for each transaction

// Generate the signature
$signature = generateEsewaSignature($total_amount, $transaction_uuid, $product_code, $secret_key);

// Store necessary data in session for retrieval in success.php
// This is important because success.php will need user_id and cart items to place the order
$_SESSION['current_transaction'] = [
    'user_id' => $user_id,
    'transaction_uuid' => $transaction_uuid,
    'total_amount' => $total_amount,
    'product_code' => $product_code,
];

// Determine the correct success and failure URLs for your setup
$success_url = "http://localhost/project/success.php"; // Adjust 'project' to your actual project folder name
$failure_url = "http://localhost/project/cart1.php?message=payment_failed"; // Redirect back to cart with a message

?>

<!DOCTYPE html>
<html>
<head>
    <title>Redirecting to eSewa...</title>
</head>
<body style="text-align: center; padding-top: 50px;">
    <h1>Please wait, redirecting to eSewa for payment...</h1>
    <form id="esewaForm" action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
        <input type="hidden" name="amount" value="<?= htmlspecialchars($total_amount) ?>">
        <input type="hidden" name="tax_amount" value="0"> <input type="hidden" name="total_amount" value="<?= htmlspecialchars($total_amount) ?>">
        <input type="hidden" name="transaction_uuid" value="<?= htmlspecialchars($transaction_uuid) ?>">
        <input type="hidden" name="product_code" value="<?= htmlspecialchars($product_code) ?>">
        <input type="hidden" name="product_service_charge" value="0">
        <input type="hidden" name="product_delivery_charge" value="0">
        <input type="hidden" name="success_url" value="<?= htmlspecialchars($success_url) ?>">
        <input type="hidden" name="failure_url" value="<?= htmlspecialchars($failure_url) ?>">
        <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
        <input type="hidden" name="signature" value="<?= htmlspecialchars($signature) ?>">
    </form>

    <script>
        document.getElementById('esewaForm').submit();
    </script>
</body>
</html>