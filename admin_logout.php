<?php
session_start();
session_destroy();
header("Location: admin_login.php"); // Redirect back to admin login
exit();
?>
