<?php
session_start();
require 'db.php';
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $pincode = $_POST['pincode'];
    $payment_method = $_POST['payment_method'];

    // Save order in database (you may need OrderMst & PaymentMst tables)
    // For now, just simulate
    echo "<div style='text-align:center; padding:50px;'>
            <h3>Thank you, $fullname!</h3>
            <p>Your order has been placed successfully.</p>
            <a href='index.php'>Continue Shopping</a>
          </div>";

    // clear cart
    unset($_SESSION['cart']);
} else {
    header("Location: checkout.php");
    exit;
}
