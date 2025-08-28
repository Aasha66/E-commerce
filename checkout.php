<?php
@include 'connect.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

// Fetch logged-in user details
$user_email = $_SESSION['email'];
$user_query = mysqli_query($conn, "SELECT * FROM `user_tbl` WHERE email = '$user_email'");

if (mysqli_num_rows($user_query) > 0) {
    $user_data = mysqli_fetch_assoc($user_query);
    $user_name = $user_data['name'];
    $user_number = $user_data['phone_no'];
    $user_email = $user_data['email'];
} else {
    $user_name = $user_number = $user_email = '';
}

// Calculate cart totals
$total_items = 0;
$grand_total = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_items += $item['quantity'];
        $grand_total += $item['price'] * $item['quantity'];
    }
}

// Handle order submission
if (isset($_POST['order_btn'])) {
    $name = $_POST['name'];
    $number = $_POST['number'];
    $email = $_POST['email'];
    $method = $_POST['method'];
    $street = $_POST['street'];
    $city = $_POST['city'];
    $country = $_POST['country'];

    if (strlen($number) != 10) {
        echo "<script>alert('Invalid number: The phone number must be exactly 10 digits');</script>";
    } else {
        $cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_email = '$user_email'");
        $price_total = 0;
        $product_name = [];

        if (mysqli_num_rows($cart_query) > 0) {
            while ($product_item = mysqli_fetch_assoc($cart_query)) {
                $product_name[] = $product_item['name'] . ' (' . $product_item['quantity'] . ') ';
                $price_total += $product_item['price'] * $product_item['quantity'];
            }
        }

        $total_product = implode(', ', array_map(function($item) {
            return $item['name'] . ' (' . $item['quantity'] . ')';
        }, $_SESSION['cart']));

        // Insert order details
        $detail_query = mysqli_query($conn, "INSERT INTO `orders`(name, number, email, method, street, city, country, total_products, total_price) VALUES('$name','$number','$email','$method','$street','$city','$country','$total_product','$grand_total')") or die('query failed');
        
        // Update purchases in the products table based on the quantities in the cart
        foreach ($_SESSION['cart'] as $item) {
            $product_id = $item['id']; // Ensure this key is included in the cart
            $quantity = $item['quantity'];
            
            // Update the purchases count in the products table
            $updatePurchasesQuery = "UPDATE products SET purchases = purchases + $quantity WHERE id = $product_id";
            mysqli_query($conn, $updatePurchasesQuery);
        }

        if ($cart_query && $detail_query) {
            foreach ($_SESSION['cart'] as $item) {
                $product_id = $item['id'];
                $quantity = $item['quantity'];
                
                // Update product quantity in the database
                $update_quantity_query = "UPDATE products SET quantity = quantity - $quantity WHERE id = $product_id";
                mysqli_query($conn, $update_quantity_query);
            }
            
            // Clear the cart
            unset($_SESSION['cart']);
            
            if ($method == 'E-sewa') {
                header('Location: esewa_payment.php');
            } elseif ($method == 'Khalti') {
                header('Location: khalti_payment.php');
            }
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style/style1.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <section class="checkout-form">
            <h1 class="heading">Complete Your Order</h1>
            <form action="checkout.php" method="post" onsubmit="return validateForm()">
                <div class="display-order">
                    <?php
                    if ($total_items > 0) {
                        foreach ($_SESSION['cart'] as $item) {
                            echo "<span>{$item['name']} ({$item['quantity']})</span>";
                        }
                        echo "<span class='grand-total'>Grand Total : Rs. " . number_format($grand_total) . "/-</span>";
                    } else {
                        echo "<span>Your cart is empty!</span>";
                    }
                    ?>
                </div>

                <div class="flex">
                    <div class="inputBox">
                        <span>Your Name</span>
                        <input type="text" name="name" value="<?= $user_name ?>" required>
                    </div>
                    <div class="inputBox">
                        <span>Your Number</span>
                        <input type="number" id="number" name="number" value="<?= $user_number ?>" required>
                    </div>
                    <div class="inputBox">
                        <span>Your Email</span>
                        <input type="email" name="email" value="<?= $user_email ?>" required>
                    </div>
                    <div class="inputBox">
                        <span>Payment Method</span>
                        <select name="method">
                            <option value="E-sewa">E-sewa</option>
                            <option value="Khalti">Khalti</option>
                        </select>
                    </div>
                    <div class="inputBox">
                        <span>Address</span>
                        <input type="text" name="street" placeholder="e.g. street name" required>
                    </div>
                    <div class="inputBox">
                        <span>City</span>
                        <input type="text" name="city" placeholder="e.g. Kathmandu" required>
                    </div>
                    <div class="inputBox">
                        <span>Country</span>
                        <input type="text" name="country" placeholder="e.g. Nepal" required>
                    </div>
                </div>
                <input type="submit" value="Order Now" name="order_btn" class="btn">
            </form>
        </section>
    </div>

    <script src="js/script.js"></script>
    <script>
        function validateForm() {
            const numberField = document.getElementById('number');
            const number = numberField.value.trim();
            if (number.length !== 10) {
                alert('Invalid number: The phone number must be exactly 10 digits.');
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
