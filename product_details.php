<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database connection
@include 'connect.php';
session_start();

// Get product ID from the URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id === 0) {
    echo "Product not found";
    exit;
}

// Fetch product details based on the ID
$sql = "SELECT id, name, category, price, image, likes, views, purchases FROM products WHERE id = $product_id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $product = $result->fetch_assoc();
   
    // Increment views only on page refresh, not AJAX calls
    if (!isset($_POST['like_product'])) {
        $views = $product['views'] + 1;
        $conn->query("UPDATE products SET views = $views WHERE id = $product_id");
        $product['views'] = $views;
    }
} else {
    echo "Product not found";
    exit;
}

// Initialize liked products array in session if it doesn't exist
if (!isset($_SESSION['liked_products'])) {
    $_SESSION['liked_products'] = array();
}

// Handle likes functionality
if (isset($_POST['like_product'])) {
    $user_ip = $_SERVER['REMOTE_ADDR']; // Using IP address to track likes

    // Check if the user has already liked this product
    $checkLikeQuery = "SELECT * FROM user_likes WHERE user_ip = '$user_ip' AND product_id = $product_id";
    $likeResult = $conn->query($checkLikeQuery);

    if ($likeResult && $likeResult->num_rows == 0) {
        // User hasn't liked this product yet, proceed with liking
        $likes = $product['likes'] + 1;

        // Update the likes count in the products table
        $conn->query("UPDATE products SET likes = $likes WHERE id = $product_id");

        // Insert into user_likes table
        $insertLikeQuery = "INSERT INTO user_likes (user_ip, product_id) VALUES ('$user_ip', $product_id)";
        $conn->query($insertLikeQuery);
        
        // Update session or like data
        $_SESSION['liked_products'][] = $product_id; // Optional: keep track in session
        $likeMessage = 'Product liked successfully!';
        $product['likes'] = $likes;
    } else {
        // User has already liked this product
        $likeMessage = 'You have already liked this product!';
    }

    echo json_encode(array(
        'message' => $likeMessage,
        'likes' => $product['likes']
    ));
    exit;
}

// Handle adding product to the cart
if (isset($_POST['add_to_cart'])) {
    $product_id = $product['id'];
    $product_name = $product['name'];
    $product_price = $product['price'];
    $product_image = $product['image'];
    $user_email = $_SESSION['email']; // Assuming the user's email is stored in session

    // Initialize cart session if not already set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Add product to the session cart array
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity']++;
    } else {
        $_SESSION['cart'][$product_id] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'image' => $product_image,
            'quantity' => 1,
        ];
    }

    // Insert into the cart table in the database
    $insertCartQuery = "INSERT INTO cart (name, price, image, quantity, user_email) VALUES ('$product_name', $product_price, '$product_image', 1, '$user_email')";
    $conn->query($insertCartQuery);
   
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?php echo $product['name']; ?> Details</title>
   <link rel="stylesheet" href="style/style1.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
   <section class="product-details">
      <h1 class="heading"><?php echo $product['name']; ?></h1>

      <div class="box">
         <img src="assets/<?php echo $product['image']; ?>" alt="Product Image">
         <div class="price">Rs. <?php echo $product['price']; ?>/-</div>
         <p>Category: <?php echo $product['category']; ?></p>
         <p>Likes: <span id="likesCount"><?php echo $product['likes']; ?></span></p>
         <p>Views: <?php echo $product['views']; ?></p>
         <p>Purchases: <?php echo $product['purchases']; ?></p>

         <!-- Like Button -->
         <button id="likeButton" class="btn">Like Product</button>

         <!-- Add to Cart Button -->
         <form action="" method="post">
            <input type="submit" class="btn" name="add_to_cart" value="Add to Cart">
         </form>
      </div>
   </section>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#likeButton').click(function() {
        $.ajax({
            url: '',
            type: 'POST',
            data: {like_product: true},
            dataType: 'json',
            success: function(response) {
                $('#likesCount').text(response.likes);
                alert(response.message);
            }
        });
    });
});
</script>

</body>
</html>
