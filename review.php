<?php
session_start();
$conn = new mysqli("localhost", "root", "", "triptastic");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Review Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $review_text = $conn->real_escape_string($_POST['review_text']);
        $rating = intval($_POST['rating']);

        if (!empty($review_text) && $rating >= 1 && $rating <= 5) {
            $insert = "INSERT INTO reviews (user_id, review_text, rating) VALUES ('$user_id', '$review_text', '$rating')";
            $conn->query($insert);
        }
    } else {
        echo "<script>alert('Please login first to leave a review.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reviews - Triptastic</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: url('review-bg.jpg') no-repeat center center fixed;
      background-size: cover;
    }

    .overlay {
      background: rgba(255, 255, 255, 0.92);
      max-width: 850px;
      margin: 50px auto;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,0,0,0.4);
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    form {
      margin-bottom: 30px;
    }

    textarea, select {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      font-size: 16px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      padding: 10px 20px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background-color: #0056b3;
    }

    .review-box {
      background: #f9f9f9;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      border-left: 6px solid #007BFF;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .review-box h3 {
      margin: 0;
      color: #007BFF;
    }

    .review-box p {
      margin: 8px 0 0;
      color: #333;
    }

    .review-box small {
      display: block;
      margin-top: 5px;
      color: #666;
    }

    .back-btn {
      display: inline-block;
      margin-bottom: 20px;
      text-decoration: none;
      color: #007BFF;
      font-weight: bold;
    }

    .back-btn:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="overlay">
    <a class="back-btn" href="Samhome.phps">&larr; Back to Home</a>
    <h1>User Reviews</h1>

    <!-- Review Submission Form -->
    <form method="POST">
      <textarea name="review_text" placeholder="Write your review here..." required></textarea>
      <select name="rating" required>
        <option value="">Rate us</option>
        <option value="5"> (5)</option>
        <option value="4"> (4)</option>
        <option value="3"> (3)</option>
        <option value="2"> (2)</option>
        <option value="1"> (1)</option>
      </select>
      <button type="submit">Submit Review</button>
    </form>

    <!-- Display All Reviews -->
    <?php
    $sql = "SELECT r.review_text, r.rating, r.submitted_at, u.name 
            FROM reviews r
            JOIN user_accounts u ON r.user_id = u.id
            ORDER BY r.submitted_at DESC";

    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo "<div class='review-box'>
                <h3>" . htmlspecialchars($row['name']) . " rated " . $row['rating'] . "/5</h3>
                <p>" . nl2br(htmlspecialchars($row['review_text'])) . "</p>
                <small>Posted on: " . $row['submitted_at'] . "</small>
              </div>";
    }

    $conn->close();
    ?>
  </div>
</body>
</html>