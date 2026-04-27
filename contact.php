<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB Connection
$conn = new mysqli("localhost", "root", "", "triptastic");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<div class='error'>Please log in to send a message.</div>";
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (user_id, subject, message) VALUES ('$user_id', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success'>Your message has been sent successfully!</div>";
    } else {
        echo "<div class='error'>Error: " . $conn->error . "</div>";
    }
}
?>
<style>
    body {
      background: url('contact-bg.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: Arial, sans-serif;
      padding: 100px;
      color: #333;
    }

    .success, .error {
      max-width: 500px;
      margin: 50px auto;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      font-size: 18px;
    }

    .success {
      background-color: #d4edda;
      color: #155724;
    }

    .error {
      background-color: #f8d7da;
      color: #721c24;
    }

    a {
      display: block;
      text-align: center;
      margin-top: 20px;
      font-weight: bold;
      color: #007bff;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
</style>
<a href="Samhome.html">← Back to Home</a>