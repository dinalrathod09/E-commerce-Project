<?php
session_start();
require 'db.php';
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT p.product_id, p.name, p.description, p.image_url, p.price 
        FROM WishlistMst w
        JOIN ProductMst p ON w.product_id = p.product_id
        WHERE w.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Wishlist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      background-color: #f9f6f1;
    }
    .wishlist-container {
      background: #f3ebd7;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
    }
    .card {
      border: none;
      border-radius: 12px;
      transition: transform 0.2s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
    }
    .btn-danger {
      border-radius: 20px;
      font-size: 14px;
    }
    .btn-back {
      border-radius: 20px;
    }
    .wishlist-title {
      font-family: 'Georgia', serif;
      font-weight: bold;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="container mt-5 wishlist-container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="wishlist-title"><i class="fa fa-heart text-danger"></i> My Wishlist</h2>

    <!-- ✅ Back button (go back to previous page) -->
    <a href="javascript:history.back()" class="btn btn-secondary btn-back">
      <i class="fa fa-arrow-left"></i> Back
    </a>
  </div>

  <div class="row">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-4">
          <div class="card mb-4">
            <img src="images/<?php echo $row['image_url']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <div class="card-body text-center">
              <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
              <p class="card-text text-muted"><?php echo htmlspecialchars($row['description']); ?></p>
              <p class="text-danger fw-bold">₹<?php echo number_format($row['price']); ?></p>

              <!-- Remove button -->
              <form method="POST" action="remove_from_wishlist.php" style="display:inline;">
                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                <button type="submit" class="btn btn-danger btn-sm">
                  <i class="fa fa-trash"></i> Remove
                </button>
              </form>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-muted">Your wishlist is empty. <a href="index.php">Start shopping</a>.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
