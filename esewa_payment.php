<?php
include 'Esetting.php';
include 'connect.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    // Redirect to login if not logged in
    header("Location: login.php");
    exit();
}

// Fetch logged-in user details
$user_email = $_SESSION['email'];

// Initialize variables for grand total and total items
$grand_total = 0;
$total_items = 0;

// Check if cart exists in session
if (isset($_SESSION['cart'])) {
    // Loop through the cart items in the session
    foreach ($_SESSION['cart'] as $item) {
        // Calculate total items
        $total_items += $item['quantity'];
        
        // Calculate total price for the item
        $grand_total += $item['price'] * $item['quantity'];
    }
} else {
    // Handle if the cart is empty
    echo "<script>alert('Your cart is empty!'); window.location.href='cart.php';</script>";
    exit();
}

// Prepare payment variables
$payment_url = $epay_url; // Epay URL
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        .total {
            font-size: 1.5em;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Checkout</h2>
        <p>Total Items: <?php echo $total_items; ?></p>
        <p>Grand Total: Rs <?php echo number_format($grand_total); ?></p>

        <form action="<?php echo $payment_url; ?>" method="POST">
            <input value="<?php echo $grand_total; ?>" name="tAmt" type="hidden">
            <input value="<?php echo $grand_total; ?>" name="amt" type="hidden">
            <input value="0" name="txAmt" type="hidden"> <!-- Assuming no extra tax -->
            <input value="0" name="psc" type="hidden">  <!-- No service charge -->
            <input value="0" name="pdc" type="hidden">  <!-- No delivery charge -->
            <input value="<?php echo $merchant_code; ?>" name="scd" type="hidden">
            <input value="<?php echo $pid; ?>" name="pid" type="hidden">
            <input value="<?php echo $successurl; ?>" type="hidden" name="su">
            <input value="<?php echo $failedurl; ?>" type="hidden" name="fu">

            <!-- Display the total amount dynamically -->
            <input value="Pay with Esewa Rs <?php echo number_format($grand_total); ?>" type="submit" class="btn btn-primary">
        </form>
    </div>

    <!-- jQuery and Bootstrap scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>
</html>
