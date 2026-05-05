<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'])) {
    if (!empty($_SESSION['force_login'])) {
        $showLoginModal = true;
        unset($_SESSION['force_login']); // only once
    } elseif (isset($_GET['showLogin']) && $_GET['showLogin'] == 1) {
        $showLoginModal = true;
    } elseif (empty($_SESSION['login_popup_shown'])) {
        $_SESSION['login_popup_shown'] = true;
        $showLoginModal = true;
    }
}

?>






<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Elegance Jewellers</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
  <link href="style1.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
              <a class="nav-link home" href="#">Home</a>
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


          <?php if (isset($_SESSION['user_id'])): ?>
    <!-- Logged in users go to wishlist -->
    <a href="wishlist.php" class="text-dark" title="Wishlist">
        <i class="fas fa-heart"></i>
    </a>
<?php else: ?>
    <!-- Guests see login popup -->
    <a href="#" class="text-dark" id="wishlist-login" title="Wishlist">
        <i class="fas fa-heart"></i>
    </a>
<?php endif; ?>



         

  
     <?php if (isset($_SESSION['user_id'])): ?>
    <a href="view_cart.php" class="text-dark">
        <i class="fas fa-shopping-cart"></i>
        <?php if ($cart_count > 0): ?>
            <span><?php echo $cart_count; ?></span>
        <?php endif; ?>
    </a>
<?php else: ?>
    <a href="#" class="text-dark" data-bs-toggle="modal" data-bs-target="#loginModal">
        <i class="fas fa-shopping-cart"></i>
    </a>
<?php endif; ?>




        </div>
      </div>
    </nav>
  </header>

  
  <!-- Banner Slider -->
   <div class="container-fluid">
  <div id="jewelryCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000" data-bs-wrap="true">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="Images/slider-10.jpg" class="d-block w-100" alt="Slide 1">
        <div class="carousel-caption">
          <h2><i>Elevate Your<br>Elegance</i></h2>
          <a href="#" class="btn btn-outline-dark btn-lg">New Arrivals</a>
        </div>
      </div>
      <div class="carousel-item">
        <img src="Images/slider-12.jpg" class="d-block w-100" alt="Slide 2">
        <div class="carousel-caption">
          <h2 class="redefined"><i>Elegance,</i><br>Redefined</h2>
          <a href="#" class="btn btn-outline-dark btn-lg">New Arrivals</a>
        </div>
      </div>
      <div class="carousel-item">
        <img src="Images/slider-11.jpg" class="d-block w-100" alt="Slide 3">
        <div class="carousel-caption">
          <h2>Fewels,<br>That's Speak</h2>
          <a href="#" class="btn  btn-outline-dark btn-lg">New Arrivals</a>
        </div>
      </div>
    </div>
  </div>
</div>
  <!--second-->
  <section class="py-5">
    <div class="container">
      <div class="row text-center">
        <div class="col-12 col-md-3 mb-4 mb-md-0">
          <div class="feature-item">
            <div class="feature-icon mb-3">
              <!-- Icon example with Bootstrap Icons -->
              <i class="bi bi-box" style="font-size: 4rem; color: #a67c52;"></i>
            </div>
            <h5>Free Shipping</h5>
            <p class="text-muted small">Enjoy free shipping on all orders</p>
          </div>
        </div>
        <div class="col-12 col-md-3 mb-4 mb-md-0">
          <div class="feature-item">
            <div class="feature-icon mb-3">
              <i class="bi bi-credit-card" style="font-size: 4rem; color: #a67c52;"></i>
            </div>
            <h5>Secured Payment</h5>
            <p class="text-muted small">Secured payment</p>
          </div>
        </div>
        <div class="col-12 col-md-3 mb-4 mb-md-0">
          <div class="feature-item">
            <div class="feature-icon mb-3">
              <i class="bi bi-arrow-counterclockwise" style="font-size: 4rem; color: #a67c52;"></i>
            </div>
            <h5>14 - Days Return</h5>
            <p class="text-muted small">Free return in 14 days</p>
          </div>
        </div>
        <div class="col-12 col-md-3">
          <div class="feature-item">
            <div class="feature-icon mb-3">
              <i class="bi bi-headset" style="font-size: 4rem; color: #a67c52;"></i>
            </div>
            <h5>Premium Support</h5>
            <p class="text-muted small">Enjoy our support 24/7</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <hr><br><br>
  <!--Collection-->
  <h1>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Our Collection</h1><br><br>

  <div class="container-fluid py-4">
    <div class="row g-0">
      <!-- Anklet -->
      <div class="col-md-3 col-sm-6 category-card">
        <a href="bracelets.php">
          <img src="Images/cls-23.jpg" class="category-image" alt="Anklet">
          <div class="category-title">BRACELETS</div>
        </a>
      </div>

      <!-- Earrings -->
      <div class="col-md-3 col-sm-6 category-card">
        <a href="earrings.php">
          <img src="Images/cls-24.jpg" class="category-image" alt="Earrings">
          <div class="category-title">EARRINGS</div>
        </a>
      </div>

      <!-- Rings -->
      <div class="col-md-3 col-sm-6 category-card">
        <a href="rings.php">
          <img src="Images/cls-25.jpg" class="category-image" alt="Rings">
          <div class="category-title">RINGS</div>
        </a>
      </div>

      <!-- Necklaces -->
      <div class="col-md-3 col-sm-6 category-card">
        <a href="necklaces.php">
          <img src="Images/cls-26.jpg" class="category-image" alt="Necklaces">
          <div class="category-title">NECKLACES</div>
        </a>
      </div>
    </div>
  </div>
  <!--banner-->
  <div class="hero">
    <div class="hero-text">
      <p class="text-uppercase">Summer Sale</p>
      <h1>Radiate Elegance,<br><em>Wear Confidence</em></h1>
      <p>
        Discover exquisitely crafted jewelry designed to complement your style.
        From timeless classics to modern statement pieces, find the perfect sparkle for every occasion.
      </p>
      <a href="#" class="btn btn-dark">Shop Collection →</a>
    </div>
  </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <footer class="footer">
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
            <li><a href="index.php">Collections</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="aboutus.php">About Us</a></li>
          </ul>
        </div>
        <!-- Collection Links -->
        <div class="col-md-3  foter3">
          <h5>Collection</h5>
          <ul class="list-unstyled">
            <li><a href="Bracelet.php">Bracelets</a></li>
            <li><a href="Earring.php">Earings</a></li>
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


    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var wlIcon = document.getElementById("wishlist-login");
    if (wlIcon) {
        wlIcon.addEventListener("click", function (e) {
            e.preventDefault();
            var loginModal = new bootstrap.Modal(document.getElementById("loginModal"));
            loginModal.show();
        });
    }
});
</script>



<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php if ($showLoginModal): ?>
        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    <?php endif; ?>
});
</script>

<script>
window.addEventListener("pageshow", function(event) {
    if (event.persisted || (performance && performance.navigation.type === 2)) {
        // Force reload when coming back with browser back button
        window.location.reload();
    }
});
</script>




  </body>
</html>
