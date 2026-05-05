<?php
include 'db.php';
$username = 'testuser'; 
$email = 'test@example.com';
$pass = password_hash('testpass', PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO usermst (fullname, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $fullname, $email, $pass);
if ($stmt->execute()) echo "user created";
else echo $stmt->error;
