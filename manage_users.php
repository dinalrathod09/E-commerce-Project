<?php
session_start();
require 'db.php';

// ✅ Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ Delete user if requested
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM UserMst WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    header("Location: manage_users.php");
    exit();
}

// ✅ Fetch all users
$sql = "SELECT user_id, fullname, email, phone, created_at FROM UserMst ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4">👤 Manage Users</h2>
  <a href="admin_index.php" class="btn btn-secondary mb-3">⬅ Back to Dashboard</a>
  
  <table class="table table-bordered table-hover">
    <thead class="table-dark">
      <tr>
        <th>User ID</th>
        <th>Fullname</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['user_id']; ?></td>
        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['phone']); ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
          <a href="manage_users.php?delete=<?php echo $row['user_id']; ?>" 
             class="btn btn-danger btn-sm"
             onclick="return confirm('Are you sure you want to delete this user?');">
             Delete
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
