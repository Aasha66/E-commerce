<?php
// Start session and include database connection
@include 'connect.php';
session_start();

// Get search term from user input
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Initialize variables
$products = [];
$result = null; // Initialize result variable
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; // Assuming user is logged in

// Fetch products based on search and category
$sql = "SELECT id, name, category, image, price, likes, views, purchases FROM products";

if (!empty($search_term)) {
    // If search term is provided, add WHERE clause for name
    $sql .= " WHERE name LIKE '%$search_term%'";
    if ($category !== 'all') {
        $sql .= " AND category = '$category'";
    }
} elseif ($category !== 'all') {
    // If only category filter is applied
    $sql .= " WHERE category = '$category'";
}

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Fetch total number of cart items from session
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
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Items</title>
   <link rel="stylesheet" href="style/style1.css">
</head>
<body>

<!-- Include Navbar -->
<?php include 'navbar.php'; ?>

<!-- Include header at the top -->
<?php include 'header.php'; ?>

<!-- Cart Icon with Total Items -->
<div class="cart-icon">
   
</div>

<!-- Main container for products -->
<div class="container">

   <!-- Latest Products Section -->
   <section class="products">
      <h1 class="heading">Latest Products</h1>

      <div class="box-container">
         <?php
         if (!empty($products)) {
            foreach ($products as $product) {
         ?>

         <!-- Clickable Product Box -->
         <a href="product_details.php?id=<?php echo $product['id']; ?>" class="box">
            <img src="assets/<?php echo $product['image']; ?>" alt="Product Image">
            <h3><?php echo $product['name']; ?></h3>
            <div class="price">Rs. <?php echo $product['price']; ?>/-</div>
         </a>

         <?php
            }
         } 
         else {
            echo "<p>No products found</p>";
         }
         ?>
      </div>

   </section>
</div>

<!-- Custom JS file link -->
<script src="js/script.js"></script>

</body>
</html>
