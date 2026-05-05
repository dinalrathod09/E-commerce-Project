<?php
session_start();

if (isset($_GET['id'])) {
    $pid = intval($_GET['id']);
    if (isset($_SESSION['cart'][$pid])) {
        unset($_SESSION['cart'][$pid]);
    }
}

header("Location: view_cart.php");
exit;
