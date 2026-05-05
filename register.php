<?php
session_start();
$conn = new mysqli("localhost", "root", "", "elegance");

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->prepare("SELECT user_id FROM usermst WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error_message = "Email already registered. Please use another one.";
    } else {
        $stmt = $conn->prepare("INSERT INTO usermst (fullname, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $email, $phone, $password);

        if ($stmt->execute()) {
            $_SESSION['fullname'] = $fullname;
            header("Location: index.php");
            exit();
        } else {
            $error_message = "Error: " . $stmt->error;
        }
    }
}
?>



 


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Elegance Jewelry</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    background: linear-gradient(135deg, #f3ebd7, #d1bfa7);
    font-family: 'Poppins', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
}

.register-container {
    background: #fff;
    padding: 60px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.15);
    width: 100%;
    max-width: 400px;
}

.register-container h2 {
    text-align: center;
    font-weight: 600;
    margin-bottom: 20px;
    color: #a67c52;
}

.form-group {
    margin-bottom: 15px;
    position: relative; /* removed double semicolon */
}

.form-group i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #a67c52;
    font-size: 16px; /* slightly bigger for clarity */
    pointer-events: none; /* prevents clicking on icon */
}

.form-control {
    width: 100%;
    padding: 10px 9px 10px 30px; /* extra space for bigger icon */
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
    transition: border-color 0.3s ease;
}

.form-control:focus {
    border-color: #a67c52;
    box-shadow: 0 0 5px rgba(166, 124, 82, 0.3);
}

.btn-register {
    background: #a67c52;
    color: #fff;
    padding: 10px;
    border: none;
    border-radius: 8px;
    width: 100%;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s ease;
}

.btn-register:hover {
    background: #8c653f;
}

.text-center {
    text-align: center;
    margin-top: 15px;
}

.text-center a {
    color: #a67c52;
    text-decoration: none;
    font-weight: 500;
}

.text-center a:hover {
    text-decoration: underline;
}
</style>

</head>
<body>

<div class="register-container">
    <h2>Create Account</h2>
    <?php if (!empty($error_message)) : ?>
        <p style="color:red; text-align:center; font-size:14px;">
            <?= $error_message ?>
        </p>
    <?php endif; ?>
    <form action="register.php" method="POST" autocomplete="off">
        
        <div class="form-group">
            <i class="fas fa-user"></i>
            <input type="text" name="fullname" class="form-control" placeholder="Full Name" autocomplete="off" required>
        </div>
        
        <div class="form-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" class="form-control" placeholder="Email Address" autocomplete="new-email" required>
        </div>
        
        <div class="form-group">
            <i class="fas fa-phone"></i>
            <input type="tel" name="phone" class="form-control" placeholder="Phone Number" autocomplete="off" required>
        </div>
        
        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="new-password" required>
        </div>
        
        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" autocomplete="off" required>
        </div>
        
        <button type="submit" class="btn-register">Register</button>
        
        <div class="text-center">
    Already have an account? <a href="index.php?showLogin=1">Login</a>
</div>

    </form>
</div>

</body>
</html>


