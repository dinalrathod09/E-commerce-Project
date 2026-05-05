<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['login_id'];
    $password = $_POST['password'];

    // ===================== CHECK ADMIN FIRST =====================
    $stmt = $conn->prepare("SELECT admin_id, username, password FROM AdminMst WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: admin_index.php");
            exit;
        } else {
            $_SESSION['login_error'] = "Invalid admin password.";
        }
    } else {
        // ===================== CHECK USER IF NOT ADMIN =====================
        $stmt = $conn->prepare("SELECT user_id, fullname, password FROM usermst WHERE email = ? OR fullname = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['fullname'] = $user['fullname'];

                if (!empty($_SESSION['redirect_after_login'])) {
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header("Location: " . $redirect);
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                $_SESSION['login_error'] = "Invalid user password.";
            }
        } else {
            $_SESSION['login_error'] = "User not found.";
        }
    }

    // If login fails → back to login form
    header("Location: index.php?showLogin=1");
    exit;
}
?>
