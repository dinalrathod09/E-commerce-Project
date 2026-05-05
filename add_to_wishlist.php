<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    // force login popup next time
    $_SESSION['force_login'] = true;
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'] ?? null;

if ($product_id) {
    // check if product already exists in wishlist
    $check = $conn->prepare("SELECT 1 FROM WishlistMst WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $exists = $check->get_result();

    if ($exists->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO WishlistMst (user_id, product_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
    }
}

// ✅ redirect back to the page user was on
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
