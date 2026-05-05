<?php
session_start();
require 'db.php';

// if your db.php creates $conn, then add this line:
$mysqli = $conn;


// If cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<div style='text-align:center; padding:50px;'>
            <h3>Your cart is empty</h3>
            <a href='index.php'>Continue Shopping</a>
          </div>";
    exit;
}

// Collect all product IDs from session
$product_ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));

// Prepare query
$sql = "SELECT product_id, name, price, image_url FROM ProductMst WHERE product_id IN ($placeholders)";
$stmt = $mysqli->prepare($sql);

// Bind params dynamically
$types = str_repeat('i', count($product_ids));
$stmt->bind_param($types, ...$product_ids);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">🛒 My Cart</h2>
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price (₹)</th>
                <th>Quantity</th>
                <th>Subtotal (₹)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): 
            $pid = $row['product_id'];
            $qty = $_SESSION['cart'][$pid];
            $subtotal = $row['price'] * $qty;
            $total += $subtotal;
        ?>
            <tr>
                <td><img src="images/<?php echo htmlspecialchars($row['image_url']); ?>" width="80"></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo number_format($row['price'], 2); ?></td>
                <td><?php echo $qty; ?></td>
                <td><?php echo number_format($subtotal, 2); ?></td>
                <td>
                    <a href="remove_from_cart.php?id=<?php echo $pid; ?>" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash"></i> Remove
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <div class="text-end">
        <h4>Total: ₹<?php echo number_format($total, 2); ?></h4>
        <a href="index.php" class="btn btn-outline-secondary">Continue Shopping</a>
        <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
    </div>
</div>

</body>
</html>
