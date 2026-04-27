<?php
// --- MySQL Database Configuration ---
$conn = new mysqli("localhost", "root", "", "triptastic");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Helper function to sanitize input
function sanitize($conn, $data) {
    return htmlspecialchars(mysqli_real_escape_string($conn, trim($data)));
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize form inputs
    $hotel    = sanitize($conn, $_POST['hotel'] ?? '');
    $name     = sanitize($conn, $_POST['name'] ?? '');
    $email    = sanitize($conn, $_POST['email'] ?? '');
    $phone    = sanitize($conn, $_POST['phone'] ?? '');
    $checkin  = sanitize($conn, $_POST['checkin'] ?? '');
    $checkout = sanitize($conn, $_POST['checkout'] ?? '');
    $guests   = sanitize($conn, $_POST['guests'] ?? '');

    // Check for missing fields
    if (empty($hotel) || empty($name) || empty($email) || empty($phone) || empty($checkin) || empty($checkout) || empty($guests)) {
        echo "Error: All fields are required.";
        exit;
    }

    // Prepare and insert into database
    $stmt = $conn->prepare("INSERT INTO hotel_booking (hotel, name, email, phone, checkin_date, checkout_date, guests) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssi", $hotel, $name, $email, $phone, $checkin, $checkout, $guests);

    if ($stmt->execute()) {
        // Stylish confirmation page
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="UTF-8">
          <title>Booking Confirmed</title>
          <style>
            body {
              font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
              background: linear-gradient(to right, #e0f7fa, #ffffff);
              display: flex;
              justify-content: center;
              align-items: center;
              height: 100vh;
              margin: 0;
            }

            .message-box {
              background-color: #ffffff;
              padding: 40px;
              border-radius: 12px;
              box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
              text-align: center;
              max-width: 500px;
              animation: fadeIn 0.5s ease;
            }

            .message-box h1 {
              color: #2e7d32;
              font-size: 26px;
              margin-bottom: 20px;
            }

            .message-box p {
              font-size: 18px;
              color: #333;
              margin-bottom: 30px;
            }

            .btn-home {
              display: inline-block;
              text-decoration: none;
              background-color: #007bff;
              color: white;
              padding: 10px 20px;
              border-radius: 6px;
              transition: background-color 0.3s ease;
            }

            .btn-home:hover {
              background-color: #0056b3;
            }

            @keyframes fadeIn {
              from { opacity: 0; transform: translateY(-10px); }
              to { opacity: 1; transform: translateY(0); }
            }
          </style>
        </head>
        <body>
          <div class="message-box">
            <h1> Booking Confirmed!</h1>
            <p>Thank you, <strong><?php echo $name; ?></strong>!<br>
            Your hotel booking at <strong><?php echo $hotel; ?></strong> has been received.</p>
            <a href="samhome.php" class="btn-home">Back to Home</a>
          </div>
        </body>
        </html>
        <?php
        exit(); // Stop further execution
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>