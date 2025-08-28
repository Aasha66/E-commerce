<?php

@include 'connect.php';
session_start();

// Check if the user is an admin
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin123@gmail.com') {
    header('Location: login.php');
    exit;
}

// Handle accept and delete actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'accept') {
        // Fetch user email from the order
        $order_query = "SELECT `name` FROM `custom_orders` WHERE `id` = $id";

        $order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);
$user_name = $order['name'];

// Update the order status to 'Accepted' and modify the message
$update_query = "UPDATE `custom_orders` SET `message` = 'Your order has been accepted.' WHERE `id` = $id";

mysqli_query($conn, $update_query);

// Send an email notification to the user
$subject = "Order Accepted";
$message = "Dear $user_name,\n\nYour custom order has been accepted. Thank you for choosing us!";
$headers = "From: admin@example.com";

// Note: You'll need to implement a way to get the user's email address for sending the notification
// This might involve adding an email field to the custom_orders table or looking it up in another table


        mail($user_email, $subject, $message, $headers);

        // Redirect to avoid resubmission on refresh
        header('Location: custom_order_details.php');
        exit;
    } elseif ($action === 'delete') {
        // Delete the order
        $delete_query = "DELETE FROM `custom_orders` WHERE `id` = $id";
        mysqli_query($conn, $delete_query);

        // Redirect to avoid resubmission on refresh
        header('Location: custom_order_details.php');
        exit;
    }
}

// Fetch custom orders from the database
$orders_query = "SELECT * FROM `custom_orders`";
$orders_result = mysqli_query($conn, $orders_query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Custom Orders Details</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        /* Style for navigation bar */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #333;
            padding: 10px 20px;
        }

        /* Style for logo */
        nav a img {
            height: 50px;
        }

        /* Style for unordered list and list items */
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            align-items: center;
        }

        nav ul li {
            margin-right: 20px;
        }

        nav ul li a {
            text-decoration: none;
            padding: 10px 15px;
            color: #fff;
            font-weight: bold;
        }

        /* Button for logout */
        .button {
            padding: 10px 20px;
            background-color: #ff4757;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .button:hover {
            background-color: #e74c3c;
        }

        /* Style for the custom orders table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        table th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        /* Action buttons */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .action-buttons a {
            text-decoration: none;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }

        .accept-button {
            background-color: #28a745;
        }

        .accept-button:hover {
            background-color: #218838;
        }

        .delete-button {
            background-color: #dc3545;
        }

        .delete-button:hover {
            background-color: #c82333;
        }

        /* Responsive navbar */
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
            }

            nav ul li {
                margin-right: 0;
            }
        }
    </style>
    <script>
        // Confirmation dialog for Accept and Delete actions
        function confirmAction(action, id) {
            var message = "Are you sure you want to " + action + " this order?";
            if (confirm(message)) {
                window.location.href = 'custom_order_details.php?action=' + action + '&id=' + id;
            }
        }
    </script>
</head>

<body>

<nav>
    <a href="admin_home.php"><img src="assets/logo/ccclogo.png" alt="Logo"></a>
    <ul>
        <li><a href="admin_home.php">Home</a></li>
        <li><a href="add_cloths.php">Add Cloths</a></li>
        <li><a href="orders.php">Orders</a></li>
        <li><a href="custom_order_details.php">Custom Orders Details</a></li>
        <li><a href="about.php">About Us</a></li>
    </ul>
    <a href="login.php"><button class="button">Log Out</button></a>
</nav>

<h1>Custom Orders Details</h1>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Design Image</th>
            <th>Measurements</th>
            <th>Message</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($orders_result) > 0) {
            while ($row = mysqli_fetch_assoc($orders_result)) {
                // Correct image path by appending the image folder
                $image_path = 'assets/imgcat/' . $row['design_image'];
                echo "
                <tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['phone']}</td>
                    <td><img src='$image_path' alt='Design Image' width='100' height='100'></td>
                    <td>{$row['measurements']}</td>
                    <td>{$row['message']}</td>
                    <td class='action-buttons'>
                        <a href='#' onclick='confirmAction(\"accept\", {$row['id']})' class='accept-button'>Accept</a>
                        <a href='#' onclick='confirmAction(\"delete\", {$row['id']})' class='delete-button'>Delete</a>
                    </td>
                </tr>
                ";
            }
        } else {
            echo "<tr><td colspan='7'>No custom orders found</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
