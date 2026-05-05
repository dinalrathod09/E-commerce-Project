<?php
session_start();

// ✅ Only allow if admin logged in
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_username'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow p-4">
            <h1 class="mb-3">👑 Admin Dashboard</h1>
            <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>!</p>

            <div class="mt-4 d-flex flex-wrap gap-3">
                <a href="manage_products.php" class="btn btn-primary">📦 Manage Products</a>
                <a href="manage_users.php" class="btn btn-secondary">👤 Manage Users</a>
                <a href="manage_orders.php" class="btn btn-success">🛒 Manage Orders</a>
                <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
