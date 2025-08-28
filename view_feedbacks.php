<?php
// Include database connection
include 'connect.php';

// Start session to check if the user is logged in as admin
session_start();

// Ensure the user is logged in as admin
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin123@gmail.com') {
    header('Location: login.php'); // Redirect to login if not admin
    exit;
}

// Fetch feedbacks from the database
$sql = "SELECT id, name, email, phone_number, message FROM feedback"; // Make sure the table name is correct
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedbacks</title>
    <link rel="stylesheet" href="style/style.css"> <!-- Include your CSS file -->
    <style>
        /* Basic table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        td {
            text-align: center;
        }

        .content h1 {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<!-- Include the admin navigation bar -->
<?php include 'admin_navbar.php'; ?>

<div class="content">
    <h1>Feedbacks</h1>
    <?php
    if ($result->num_rows > 0) {
        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Message</th>
                </tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . htmlspecialchars($row["id"]) . "</td>
                    <td>" . htmlspecialchars($row["name"]) . "</td>
                    <td>" . htmlspecialchars($row["email"]) . "</td>
                    <td>" . htmlspecialchars($row["phone_number"]) . "</td>
                    <td>" . htmlspecialchars($row["message"]) . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No feedbacks found.</p>";
    }
    $conn->close();
    ?>
</div>

</body>
</html>
