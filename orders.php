<?php
session_start();
@include 'connect.php';

// Check if the user is an admin
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin123@gmail.com') {
    header('Location: login.php');
    exit;
}

// Rest of the existing code...
if (isset($_GET['accept_order'])) {
    $order_id = $_GET['accept_order'];
    $accept_query = mysqli_query($conn, "UPDATE `orders` SET status = 'Accepted' WHERE id = $order_id");
    if ($accept_query) {
        $message[] = 'Order accepted successfully';
    } else {
        $message[] = 'Failed to accept order';
    }
}

if (isset($_GET['deliver_order'])) {
    $order_id = $_GET['deliver_order'];
    $deliver_query = mysqli_query($conn, "UPDATE `orders` SET status = 'Delivered' WHERE id = $order_id");
    if ($deliver_query) {
        $message[] = 'Order delivered successfully';
    } else {
        $message[] = 'Failed to deliver order';
    }
}

// Handle Delete Order
if (isset($_GET['delete_order'])) {
    $order_id = $_GET['delete_order'];
    $delete_query = mysqli_query($conn, "DELETE FROM `orders` WHERE id = $order_id");
    if ($delete_query) {
        $message[] = 'Order deleted successfully';
    } else {
        $message[] = 'Failed to delete order';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Order Details</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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

        .btn {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 5px;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .delete-btn {
            background-color: red;
            padding: 10px 20px;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .delete-btn:hover {
            background-color: darkred;
        }

        .message {
            margin: 20px 0;
            padding: 10px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
        }

        .action-group {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .action-group a {
            margin: 0 5px;
        }

        .order-summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #e9ecef;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .order-summary .grand-total {
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>

<body>

<?php include 'admin_navbar.php'; // Including the admin navbar ?>

<?php
if (isset($message)) {
    foreach ($message as $msg) {
        echo '<div class="message"><span>' . $msg . '</span></div>';
    }
}
?>

<h1>Order Details</h1>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Contact Number</th>
            <th>Email</th>
            <th>Payment Method</th>
            <th>Address</th>
            <th>Total Products</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Order Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $select_orders = mysqli_query($conn, "SELECT * FROM `orders`");
        if (mysqli_num_rows($select_orders) > 0) {
            while ($row = mysqli_fetch_assoc($select_orders)) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['number']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['method']}</td>
                    <td>{$row['street']}, {$row['city']}, {$row['country']}</td>
                    <td>{$row['total_products']}</td>
                    <td>Rs. {$row['total_price']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['order_date']}</td>
                    <td>
                        <div class='action-group'>
                            <a href='admin_orders.php?accept_order={$row['id']}' class='btn'>Accept</a>
                            <a href='admin_orders.php?deliver_order={$row['id']}' class='btn'>Deliver</a>
                            <a href='admin_orders.php?delete_order={$row['id']}' class='delete-btn' onclick='return confirm(\"Are you sure you want to delete this order?\");'>Delete</a>
                        </div>
                    </td>
                </tr>";            }
        } else {
            echo "<tr><td colspan='11'>No orders found</td></tr>";
        }
        ?>
    </tbody>
</table>

<!-- Order Summary Section -->
<div class="order-summary">
    <?php
    $total_orders = mysqli_query($conn, "SELECT SUM(total_price) AS grand_total FROM `orders`");
    $total_row = mysqli_fetch_assoc($total_orders);
    $grand_total = $total_row['grand_total'] ? $total_row['grand_total'] : 0;

    if ($grand_total > 0) {
        echo "<span class='grand-total'>Total Revenue: Rs. " . number_format($grand_total) . "/-</span>";
    } else {
        echo "<span>No revenue generated yet!</span>";
    }
    ?>
</div>

</body>
</html>
