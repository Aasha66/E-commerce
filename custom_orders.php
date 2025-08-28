<?php

@include 'connect.php';
session_start();

// Check if the user is an admin
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin123@gmail.com') {
    header('Location: login.php');
    exit;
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
    <title>Admin - Custom Orders</title>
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
            position: relative;
            margin-right: 20px;
        }

        nav ul li a {
            text-decoration: none;
            padding: 10px 15px;
            color: #fff;
            font-weight: bold;
        }

        /* Dropdown style */
        nav ul .dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #fff;
            padding: 10px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
            z-index: 1;
        }

        nav ul .dropdown li {
            margin: 0;
            padding: 0;
        }

        nav ul .dropdown li a {
            padding: 5px 15px;
            white-space: nowrap;
            color: #333;
        }

        /* Show dropdown on hover */
        nav ul li:hover .dropdown {
            display: block;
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

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        table th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        /* Responsive navbar */
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
            }

            nav ul li {
                margin-right: 0;
            }

            nav ul .dropdown {
                position: relative;
                top: 0;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="admin_home.php"><img src="assets/logo/ccclogo.png" alt="Logo"></a>
    <ul>
        <li><a href="admin_home.php">Home</a></li>
        <li><a href="add_cloths.php">Add Cloths</a></li>
        <li><a href="orders.php">Orders</a></li> <!-- Orders link -->
        <li>
            <a href="#">Category</a>
            <ul class="dropdown">
                <li><a href="manage_category.php?category=Men">Men</a></li>
                <li><a href="manage_category.php?category=Women">Women</a></li>
                <li><a href="manage_category.php?category=Child">Child</a></li>
                <li><a href="manage_category.php?category=All">All</a></li>
            </ul>
        </li>
        <li><a href="about.php">About Us</a></li>
    </ul>
    <a href="login.php"><button class="button">Log Out</button></a>
</nav>

<h1>Custom Orders</h1>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Design Image</th>
            <th>Measurements</th>
            <th>Message</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($orders_result) > 0) {
            while ($row = mysqli_fetch_assoc($orders_result)) {
                echo "
                <tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['phone']}</td>
                    <td><a href='uploads/{$row['design_image']}' target='_blank'>View Image</a></td>
                    <td>{$row['measurements']}</td>
                    <td>{$row['message']}</td>
                </tr>
                ";
            }
        } else {
            echo "<tr><td colspan='6'>No custom orders found</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
