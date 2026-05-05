<?php
session_start();
require 'db.php';

// 🔹 Add this block just after session_start & require
if (isset($_GET['add_to_cart'])) {
    $pid = intval($_GET['add_to_cart']);
    $_SESSION['cart'][] = $pid; // store product ID in cart
    header("Location: view_cart.php");
    exit;
}

// your existing SQL query + HTML structure continues below...



$category_id = 4; // Earrings

// Get all earrings from ProductMst
$sql = "SELECT product_id, name, description, image_url, price FROM ProductMst WHERE category_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result = $stmt->get_result();

// ✅ Fetch user's wishlist items
$wishlist_items = [];
if (isset($_SESSION['user_id'])) {
    $check = $conn->prepare("SELECT product_id FROM WishlistMst WHERE user_id = ?");
    $check->bind_param("i", $_SESSION['user_id']);
    $check->execute();
    $res = $check->get_result();
    while ($row_w = $res->fetch_assoc()) {
        $wishlist_items[] = $row_w['product_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Earrings Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style1.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<header>



<?php
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];

    if (isset($mysqli)) {
        $cartStmt = $mysqli->prepare("SELECT SUM(quantity) as total FROM OrderMst WHERE user_id = ? AND status = 'cart'");
        $cartStmt->bind_param("i", $uid);
        $cartStmt->execute();
        $cartRes = $cartStmt->get_result()->fetch_assoc();
        $cart_count = $cartRes['total'] ?? 0;
    }
}
?>





    <nav class="navbar navbar-expand-lg" style="background-color: #f3ebd7; border-bottom:1px solid #e0d8c1;">
      <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand fw-bold fst-italic" href="index.php">
          <h4>Elegance<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Jewellers</h4>
        </a>

        <!-- Mobile toggle button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Center menu -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNavDropdown">
          <ul class="navbar-nav mx-auto gap-4">
            <li class="nav-item">
              <a class="nav-link home" href="index.php">Home</a>
            </li>

            <!-- PRODUCTS (with dropdown) -->
            <li class="nav-item dropdown">
              <a class="nav-link home" href="#" role="button" data-bs-toggle="dropdown">Collection</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="Necklace.php?category_id=1">Necklace</a></li>
                <li><a class="dropdown-item" href="Earrings.php?category_id=2">Earrings</a></li>
                <li><a class="dropdown-item" href="Ring.php?category_id=3">Rings</a></li>
                <li><a class="dropdown-item" href="Bracelet.php?category_id=4">Bracelets</a></li>
              </ul>


            </li>

            <li class="nav-item">
              <a class="nav-link home" href="contactus.php">Contact us</a>
            </li>

            <li class="nav-item">
              <a class="nav-link home" href="aboutus.php">About us</a>
            </li>
          </ul>
        </div>

        <!-- Right-Side Icons -->
        <div class="d-flex align-items-center gap-3">
          <?php if (isset($_SESSION['user_id'])): ?>
   <span class="text-dark">Hi, <?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
   <a href="logout.php" class="btn btn-sm btn-outline-dark">Logout</a>
<?php else: ?>
   <a href="register.php" class="text-dark" title="Login">
      <i class="fas fa-user"></i>
   </a>
<?php endif; ?>


          <?php if (!isset($_SESSION['user_id'])): ?>
   <!-- Not logged in → force login popup -->
   <a href="#" class="text-dark" title="Wishlist" data-bs-toggle="modal" data-bs-target="#loginModal">
       <i class="fas fa-heart"></i>
   </a>
   <a href="#" class="text-dark" title="Cart" data-bs-toggle="modal" data-bs-target="#loginModal">
       <i class="fas fa-shopping-cart"></i>
   </a>
<?php else: ?>
   <!-- Logged in → go to real pages -->
   <a href="wishlist.php" class="text-dark" title="Wishlist">
       <i class="fas fa-heart"></i>
   </a>
   <a href="view_cart.php" class="text-dark" title="Cart">
       <i class="fas fa-shopping-cart"></i>
   </a>
<?php endif; ?>



        </div>
      </div>
    </nav>
  </header>

<br><br>
<nav aria-label="breadcrumb">
    <div class="breadcrumb">
      <div class="breadcrumb-item"><a href="index.php" style="text-decoration: none;">Home</a> / Bracelet</div>
    </div>
</nav>
<br>

<h1><i>BRACELETS</i></h1><br>
<br><br><br>

<div class="bracelets-gallery">
  <?php while ($row = $result->fetch_assoc()): ?>
    <div class="bracelets-item">
      <div class="image-container">
        <!-- ✅ Product Image -->
        <img src="images/<?php echo $row['image_url']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
        
        <!-- ✅ Wishlist + Cart -->
        <div class="hover-buttons">
          <?php if (in_array($row['product_id'], $wishlist_items)): ?>
            <!-- Already in wishlist -->
            <form method="POST" action="remove_from_wishlist.php" style="display:inline;">
              <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
              <button type="submit"><i class="fa fa-heart-broken" title="Remove"></i></button>
            </form>
          <?php else: ?>
            <!-- Not in wishlist -->
            <form method="POST" action="add_to_wishlist.php" style="display:inline;">
              <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
              <button type="submit"><i class="fa fa-heart" title="Add"></i></button>
            </form>
          <?php endif; ?>
          
          <form action="add_to_cart.php" method="POST" class="d-inline">
    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
    <button type="submit" class="btn btn-outline-dark">
        <i class="fas fa-shopping-cart"></i>
    </button>
</form>

        </div>
        <form method="POST" action="add_to_cart.php" >
    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" name="add_to_cart" class="btn btn-dark">Add to Cart</button>
</form>





      </div><br>
      
      <!-- ✅ Product Details -->
      <h3 class="about"><?php echo htmlspecialchars($row['name']); ?></h3><br>
      <h2 class="price">₹<?php echo $row['price']; ?></h2>
    </div>
  <?php endwhile; ?>
</div>

<footer class="footer">
  <div class="container">
    <div class="row">
      <!-- Info -->
      <div class="col-md-4 foter1">
        <h4>Elegance Jewelry</h4>
        <p>Creating timeless pieces that celebrate life's most precious moments since 2005.</p>
        <p>312, Superdiamond Market</p>
        <p>+91 22 6212 5000</p>
      </div>
      <!-- Navigation Links -->
      <div class="col-md-2 foter2">
        <h5>Pages</h5>
        <ul class="list-unstyled">
          <li><a href="index.php">Home</a></li>
          <li><a href="Bracelet.php">Collection</a></li>
          <li><a href="contactus.php">Contact Us</a></li>
          <li><a href="aboutus.php">About Us</a></li>
        </ul>
      </div>
      <!-- Collection Links -->
      <div class="col-md-3 foter3">
        <h5>Collection</h5>
        <ul class="list-unstyled">
          <li><a href="Bracelet.php">Bracelets</a></li>
          <li><a href="Earrings.php">Earrings</a></li>
          <li><a href="Ring.php">Rings</a></li>
          <li><a href="Necklace.php">Necklace</a></li>
        </ul>
      </div>
      <!-- Social Media Links -->
      <div class="col-md-3 foter4">
        <h5>Social Media</h5>
        <ul class="list-unstyled">
          <li><a href="#">Facebook</a></li>
          <li><a href="#">Instagram</a></li>
          <li><a href="#">Twitter</a></li>
          <li><a href="#">LinkedIn</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="login.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Login</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?php if(!empty($_SESSION['login_error'])): ?>
            <div class="alert alert-danger">
              <?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?>
            </div>
          <?php endif; ?>

          <div class="mb-3">
            <label>Username / Email</label>
            <input type="text" name="login_id" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <p class="mt-2 text-center">
              New here? <a href="register.php">Create a new account</a>
            </p>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary w-100" type="submit">Login</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
body {
  font-family: 'Segoe UI', sans-serif;
  background-color: #f3ebd7;
  padding: 40px;
}

.bracelets-section h1 {
  font-size: 36px;
  margin-bottom: 10px;
}

.description {
  font-size: 19px;
  color: #555;
  margin-bottom: 40px;
}

.bracelets-gallery {
  display: flex;
  justify-content: center;
  gap: 30px;
  flex-wrap: wrap; 
}

.bracelets-item:hover {
  transform: translateY(-9px);
}
.image-container {
  position: relative;
  overflow: hidden; 
}

.image-container img {
  width:  100%;
  border-radius: 10px;
  display: block;
}

.hover-buttons {
  position: absolute;
  top: 20px;
  right: 20px;
  display: flex;
  flex-direction: column;
  gap: 5px;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.hover-buttons button {
  background: rgb(225, 219, 219);
  color: rgb(12, 2, 2);
  border: none;
  padding: 20px;
  border-radius: 20px;
  cursor: pointer;
}

.image-container:hover .hover-buttons {
  opacity: 1;
}

.hover-buttons button:hover {
  background-color: #d4af37;
}
.bracelets-item h3 {
  margin-top: 10px;
  font-size: 18px;
}

.bracelets-item p {
  color: #888;
  font-size: 15px;
}
.btn1{
  align-items: center;
  border: none;
  justify-content: center;
  display: block;
  height: 50px;
  width: 355px;
  background-color: #37311c;
  font-weight: bold;
  cursor: pointer;
  border-radius: 10px;
  color: #ebf3ea;
  transition: background 0.3s ease;
  margin: 0 auto;
  font-size: large;
}
.btn1:hover {
  background-color: #d4af37;
}

.btn:hover {
  background-color: #58491c;
}

.product-container:hover .btn {
  display: flex;
}

.bracelets-item {
width: 25%;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
