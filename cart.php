<?php
// Start the session at the very beginning of the script
session_start();

// Include the database connection file
require_once 'connect.php';

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Handle quantity updates
if (isset($_POST['update_update_btn'])) {
    $update_value = $_POST['update_quantity'];
    $update_id = $_POST['update_quantity_id'];

    $stmt = $conn->prepare("SELECT quantity FROM products WHERE id = ?");
    $stmt->bind_param("i", $update_id);  // Use the correct product id
    $stmt->execute();
    $result = $stmt->get_result();
    $product_data = $result->fetch_assoc();  // Fetch the product data

    // Ensure $product_data exists before accessing its elements
    if ($product_data && $update_value <= $product_data['quantity']) {
        $_SESSION['cart'][$update_id]['quantity'] = $update_value;
    } else {
        echo "<script>alert('Requested quantity not available. Maximum available: " . $product_data['quantity'] . "');</script>";
    }
}

// Handle product removal from the cart
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
}

// Handle deletion of all products from the cart
if (isset($_GET['delete_all'])) {
    $_SESSION['cart'] = array(); // Clear the entire cart
}

// Calculate total number of items in the cart
$total_items = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_items += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shopping Cart</title>

   <!-- Font Awesome CDN link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS file link -->
   <link rel="stylesheet" href="style/style1.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- Cart Icon with Total Items -->
<div class="cart-icon">
    <!-- <a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart </a> -->
</div>

<div class="container">

<section class="shopping-cart">

   <h1 class="heading">Shopping Cart</h1>

   <table>

      <thead>
         <th>Image</th>
         <th>Name</th>
         <th>Price</th>
         <th>Quantity</th>
         <th>Total Price</th>
         <th>Action</th>
      </thead>

      <tbody>

         <?php 
         $grand_total = 0;
         if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
            foreach ($_SESSION['cart'] as $item) {
               if (!isset($item['id'])) continue; // Ensure $item has 'id'
               
               $product_id = $item['id'];
               
               // Fetch the current quantity from the database for each product
               $stmt = $conn->prepare("SELECT quantity FROM products WHERE id = ?");
               $stmt->bind_param("i", $product_id);
               $stmt->execute();
               $result = $stmt->get_result();
               $product_data = $result->fetch_assoc();
               
               // Ensure $product_data exists before using it
               if ($product_data) {
                   $sub_total = $item['price'] * $item['quantity'];
                   $grand_total += $sub_total;
         ?>

         <tr>
            <td><img src="assets/<?php echo $item['image']; ?>" height="100" alt=""></td>
            <td><?php echo $item['name']; ?></td>
            <td>Rs. <?php echo number_format($item['price']); ?>/-</td>
            <td>
               <form action="" method="post">
                  <input type="hidden" name="update_quantity_id" value="<?php echo $item['id']; ?>" >
                  <input type="number" name="update_quantity" min="1" max="<?php echo $product_data['quantity']; ?>" value="<?php echo $item['quantity']; ?>" onchange="checkStock(this, <?php echo $product_data['quantity']; ?>)">
                  <input type="submit" value="Update" name="update_update_btn">
               </form>   
            </td>
            <td>Rs. <?php echo number_format($sub_total); ?>/-</td>
            <td>
               <a href="cart.php?remove=<?php echo $item['id']; ?>" onclick="return confirm('Remove item from cart?')" class="delete-btn">
                   <i class="fas fa-trash"></i> Remove
               </a>
            </td>
         </tr>
         <?php
               }
            }
         } else {
            echo "<tr><td colspan='6'>Your cart is empty!</td></tr>";
         }
         ?>
         <tr class="table-bottom">
            <td><a href="items.php" class="option-btn" style="margin-top: 0;">Continue Shopping</a></td>
            <td colspan="3">Grand Total</td>
            <td>Rs. <?php echo number_format($grand_total); ?>/-</td>
            <td>
               <a href="cart.php?delete_all" onclick="return confirm('Are you sure you want to delete all?');" class="delete-btn"> 
                   <i class="fas fa-trash"></i> Delete All 
               </a>
            </td>
         </tr>

      </tbody>

   </table>

   <div class="checkout-btn">
      <a href="checkout.php" class="btn <?= ($grand_total > 1) ? '' : 'disabled'; ?>">Proceed to Checkout</a>
   </div>

</section>

</div>

<!-- Custom JS file link -->
<script src="script.js"></script>
<script>
function checkStock(input, maxStock) {
    if (parseInt(input.value) > maxStock) {
        alert('Sorry, only ' + maxStock + ' items are available in stock.');
        input.value = maxStock;
    }
}
</script>

</body>
</html>
