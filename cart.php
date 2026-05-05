<?php
session_start();
require 'db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['force_login'] = true;
    $_SESSION['login_reason'] = "Please login to add items to your cart.";
    $_SESSION['redirect_after_login'] = $_SERVER['HTTP_REFERER'];
    header("Location: index.php");
    exit;
}

// Get product id from URL
if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    $user_id = $_SESSION['user_id'];

    // Insert into cart table
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)
                            ON DUPLICATE KEY UPDATE quantity = quantity + 1");
    $stmt->bind_param("ii", $user_id, $product_id);

    if ($stmt->execute()) {
        header("Location: cart.php"); // ✅ Redirect to cart
        exit;
    } else {
        echo "Error adding to cart: " . $stmt->error;
    }
} else {
    echo "No product selected.";
}
?>
