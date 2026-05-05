<?php
session_start();
require 'db.php';
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT o.order_id, o.quantity, o.order_date, p.name, p.price, p.image_url
        FROM OrderMst o
        JOIN ProductMst p ON o.product_id = p.product_id
        WHERE o.user_id = ? AND o.order_id NOT IN (SELECT order_id FROM PaymentMst)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Orders</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2>Your Pending Orders</h2>
    <form method="POST" action="checkout.php">
    <table class="table table-bordered">
        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
        <?php
        $grand_total = 0;
        while ($row = $result->fetch_assoc()):
            $total = $row['price'] * $row['quantity'];
            $grand_total += $total;
        ?>
        <tr>
            <td><img src="<?php echo $row['image_url']; ?>" width="60"></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>₹<?php echo $row['price']; ?></td>
            <td>₹<?php echo $total; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h4>Grand Total: ₹<?php echo $grand_total; ?></h4>
    <input type="hidden" name="amount" value="<?php echo $grand_total; ?>">

    <select name="payment_mode" class="form-select w-25 mb-3" required>
        <option value="COD">Cash on Delivery</option>
        <option value="UPI">UPI</option>
        <option value="NetBanking">NetBanking</option>
    </select>
    <br>
    <button type="submit" class="btn btn-success">Proceed to Payment</button>
    </form>
</div>

</body>
</html>
