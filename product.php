<?php
session_start();
require 'db.php';

// Get category_id from URL
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

// Fetch category name
$catStmt = $mysqli->prepare("SELECT category_name FROM CategoryMst WHERE category_id = ?");
$catStmt->bind_param("i", $category_id);
$catStmt->execute();
$catResult = $catStmt->get_result();
$category = $catResult->fetch_assoc();

if (!$category) {
    die("Category not found.");
}

// Fetch products in category
$stmt = $mysqli->prepare("SELECT * FROM ProductMst WHERE category_id = ?");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$products = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($category['category_name']); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4"><?php echo htmlspecialchars($category['category_name']); ?></h2>
    <div class="row g-4">
        <?php while ($row = $products->fetch_assoc()): ?>
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm">
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
                        <p class="fw-bold">₹<?php echo number_format($row['price'], 2); ?></p>

                        <!-- Wishlist Button -->
                        <form action="add_to_wishlist.php" method="POST" class="d-inline">
                            <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-heart"></i>
                            </button>
                        </form>

                        <!-- Add to Cart Button -->
                        <form action="add_to_order.php" method="POST" class="d-inline">
                            <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-outline-dark">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
