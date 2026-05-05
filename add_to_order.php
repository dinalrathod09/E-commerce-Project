<?php
session_start();
require 'db.php';

// ✅ Ensure correct DB connection variable
if (!isset($mysqli) && isset($conn)) {
    $mysqli = $conn;
}

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $user_id   = $_SESSION['user_id'];
    $product_id = (int) $_POST['product_id'];
    $quantity   = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;

    // 🔍 Check if product is already in OrderMst with status 'cart'
    $check = $mysqli->prepare("SELECT quantity FROM OrderMst WHERE user_id = ? AND product_id = ? AND status = 'cart'");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        // ✅ Update quantity if exists
        $row = $res->fetch_assoc();
        $newQty = $row['quantity'] + $quantity;

        $update = $mysqli->prepare("UPDATE OrderMst SET quantity = ? WHERE user_id = ? AND product_id = ? AND status = 'cart'");
        $update->bind_param("iii", $newQty, $user_id, $product_id);
        $update->execute();
    } else {
        // ✅ Insert new row
        $insert = $mysqli->prepare("INSERT INTO OrderMst (user_id, product_id, quantity, status) VALUES (?, ?, ?, 'cart')");
        $insert->bind_param("iii", $user_id, $product_id, $quantity);
        $insert->execute();
    }

    echo "<script>alert('Product added to cart!'); window.history.back();</script>";
} else {
    echo "<script>alert('Invalid request!'); window.history.back();</script>";
}
?>
