<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
// If session cart doesn't exist, create it
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Count items in session cart
$cart_count = count($_SESSION['cart']);


ini_set('display_errors',1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elegance Jewellers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />

    <link href="style1.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body style="background-color: white;">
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


    <section class="container py-5 border-bottom">
        <div class="row">
            <div class="col-12 mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html" style="text-decoration: none;">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About Us</li>
                    </ol>
                </nav>
            </div>

            <div class="col-md-6">
                <h1 class="display-4 fw-bold text-uppercase" style="font-size: 3rem; margin-top: 2%;">welcome to
                    elegance</h1>
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <p class="text-muted">
                    At Elegance, we believe jewelry is more than an accessory—it’s a reflection of your story. With a
                    passion for craftsmanship and a commitment to quality, we create timeless pieces that celebrate
                    life’s moments, big and small. From delicate everyday essentials to statement designs, each
                    creation is crafted to inspire and shine for generations.
                </p>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="row">
            <img class="img-fluid" src="images/info.jpg" alt="image not found">
        </div>
    </div>
    <br><br><br>
    <div class="container">
        <div class="row text-center">
            <div class="establish" style="font-size: 2rem;"><b>Established - 1995</b></div>
            <p style="color: grey; margin-top: 2%;">Siblings John Smith and Carla made a life-changing decision back in 1995: quitting
                their jobs in
                Architecture and Finance<br>
                to fulfil their vision of creating an industry-changing jewelry brand. Elegance is the result of a balanced
                combination of the<br>
                creative and business worlds, working together towards the disruption of the jewelry industry.</p>
            <p style="color: grey;">Headquartered in Sydney, Elegance is currently available in more than 2000 points of sale worldwide and has
                become an<br>
                internationally recognized brand.</p>
        </div>
    </div><br><br><br>
    <div class="container-fluid">
        <div class="row">
            <img class="img-fluid" src="images/info2.jpg" alt="img not found">
        </div>
    </div>
<!--Footer-->

 <footer class="footer" style="background-color: #f3ebd7;">
    <div class="container">
      <div class="row">
        <!-- Info -->
        <div class="col-md-4 foter1">
          <h4>Elegance Jewelry</h4>
          <p>
            Creating timeless pieces that celebrate life's most precious moments since 2005.
          </p>
          <p> 312, Superdiamond Market</p>
          <p> +91 22 6212 5000</p>
        </div>
        <!-- Navigation Links -->
        <div class="col-md-2  foter2">
          <h5>Pages</h5>
          <ul class="list-unstyled">
            <li><a href="index.php">Home</a></li>
            <li><a href="aboutus.html">Collections</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="aboutus.php">About Us</a></li>
          </ul>
        </div>
        <!-- Collection Links -->
        <div class="col-md-3  foter3">
          <h5>Collection</h5>
          <ul class="list-unstyled">
            <li><a href="Bracelet.php">Bracelets</a></li>
            <li><a href="Earrings.php">Earings</a></li>
            <li><a href="Ring.php">Rings</a></li>
            <li><a href="Necklace.php">Necklaces</a></li>
          </ul>
        </div>
        <!-- Social Media Links -->
        <div class="col-md-3  foter4">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>