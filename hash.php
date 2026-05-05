<?php
$plain = "admin123";
$hash = '$2y$10$DawT8NTm7ie5yKbByJTFHub0rojgCm1A5EE.qH4AgwRJEo5jDXNB2'; // from your DB

if (password_verify($plain, $hash)) {
    echo "✅ Match: admin123 is correct!";
} else {
    echo "❌ No match: hash is for a different password.";
}
