<?php
// Start session to store success/error messages
session_start();

// Database connection settings
$host = "localhost"; // usually "localhost"
$user = "root";      // your DB username
$pass = "";          // your DB password
$dbname = "elegance"; // your database name

// Create DB connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get and sanitize form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: contactus.php");
        exit();
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        
        // Send email notification to admin
        $to = "bca2023dinal2037@tnraocollege.org"; // Change to your email
        $subject = "New Contact Form Submission";
        $body = "You have received a new message from $name ($email):\n\n$message";
        $headers = "From: no-reply@elegance.com";

        mail($to, $subject, $body, $headers);

        $_SESSION['success'] = "Your message has been sent successfully!";
    } else {
        $_SESSION['error'] = "Something went wrong. Please try again.";
    }

    $stmt->close();
    $conn->close();

    // Redirect back to contact page
    header("Location: contactus.php");
    exit();
} else {
    header("Location: contactus.php");
    exit();
}
?>
