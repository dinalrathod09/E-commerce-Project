<?php
session_start();
require 'db.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<div style='text-align:center; padding:50px;'>
            <h3>Your cart is empty</h3>
            <a href='index.php'>Continue Shopping</a>
          </div>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Checkout</h2>

    <form method="POST" action="place_order.php" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" name="fullname" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-12">
            <label class="form-label">Shipping Address</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Pincode</label>
            <input type="text" name="pincode" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Payment Method</label>
            <select name="payment_method" class="form-control" required>
                <option value="cod">Cash on Delivery</option>
                <option value="card">Credit/Debit Card</option>
                <option value="upi">UPI</option>
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-success">Place Order</button>
            <a href="view_cart.php" class="btn btn-secondary">Back to Cart</a>
        </div>
    </form>
</div>

</body>
</html>
