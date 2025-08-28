<?php
session_start(); // Start the session to access session variables

include 'connect.php';

// Create connection
$conn = new mysqli("localhost", "root", "", "ccc");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables for user details
$user_name = '';
$user_email = '';
$user_phone = '';

// Fetch user details from the database if the user is logged in
if (isset($_SESSION['user_id'])) { // Assuming user_id is stored in session after login
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT name, email, phone_number FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($user_name, $user_email, $user_phone);
    $stmt->fetch();
    $stmt->close();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data and sanitize inputs
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone_number = trim($_POST['phone']);
    $message = trim($_POST['message']);

    // Prepare and execute SQL query to insert form data into database
    $stmt = $conn->prepare("INSERT INTO feedback (name, email, phone_number, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone_number, $message);

    // Execute the statement and check if it was successful
    if ($stmt->execute()) {
        echo "<script>alert('Form submitted successfully!');</script>";
    } else {
        echo "<script>alert('Error submitting form: " . $stmt->error . "');</script>";
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="style/feedback.css">
  <title>Give Your Feedback</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: "Lato", sans-serif;
    }

    body {
      background-color: #f2f2f2;
    }

    .container {
      background-color: white;
      border-radius: 10px;
      padding: 20px;
      width: 40%;
      margin: 0 auto;
      margin-top: 50px;
      box-shadow: 0px 0px 10px #888888;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
    }

    input[type=text], input[type=email], select, textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #0c0c0c;
      border-radius: 4px;
      box-sizing: border-box;
      margin-top: 6px;
      margin-bottom: 16px;
    }

    input[type=submit] {
      background-color: #4CAF50;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    input[type=submit]:hover {
      background-color: #47474b;
    }
  </style>
</head>

<body>
  <?php include('navbar.php'); ?>

  <div class="container">
    <h1 style="color:green;">Have Your Words</h1>
    <form id="feedbackForm" action="#" method="POST">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" placeholder="Your name.." value="<?php echo htmlspecialchars($user_name); ?>" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="Your email.." value="<?php echo htmlspecialchars($user_email); ?>" required>

      <label for="phone-number">Phone Number</label>
      <input type="text" id="phone" name="phone" placeholder="Your phone number.." pattern="[0-9]{10}" value="<?php echo htmlspecialchars($user_phone); ?>" required>

      <label for="message">Message</label>
      <textarea id="message" name="message" placeholder="Write something.." style="height: 90px;" required></textarea>

      <input type="submit" value="Submit">
    </form>
  </div>

  <?php include('footer.php'); ?>

  <script>
    document.getElementById('feedbackForm').addEventListener('submit', function(event) {
      var name = document.getElementById('name').value.trim();
      var email = document.getElementById('email').value.trim();
      var phone = document.getElementById('phone').value.trim();
      var message = document.getElementById('message').value.trim();
      
      var phonePattern = /^[0-9]{10}$/;

      if (!name || !email || !phone || !message) {
          alert('Please fill out all fields.');
          event.preventDefault();  // Prevent form submission if any field is empty
      } else if (!phonePattern.test(phone)) {
          alert('Please enter a valid 10-digit phone number.');
          event.preventDefault();  // Prevent form submission if phone number is invalid
      }
    });
  </script>
</body>
</html>