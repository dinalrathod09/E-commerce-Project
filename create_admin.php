<?php
include 'db.php';

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO AdminMst (username, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
    echo "✅ Admin inserted successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}
?>
