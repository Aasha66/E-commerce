<?php
// Start session and include database connection
@include 'connect.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header('Location: login.php'); // Redirect to login page if not logged in
    exit;
}

// Check if logged-in user is admin
$is_admin = ($_SESSION['email'] === 'admin123@gmail.com');

// Initialize popup message
$popup_message = "";

// Handle adding a new product
if ($is_admin && isset($_POST['add_product'])) {
    $product_name = $_POST['p_name'];
    $product_price = $_POST['p_price'];
    $product_category = $_POST['product_category'];
    $product_quantity = $_POST['p_quantity'];
    $product_image = $_FILES['p_image']['name'];
    $product_image_tmp_name = $_FILES['p_image']['tmp_name'];
    $product_image_folder = 'assets/' . $product_image;

    if (empty($product_name) || empty($product_price) || empty($product_image) || empty($product_quantity)) {
        $popup_message = 'Please fill out all fields';
    } else {
        // Insert query to add product along with quantity
        $insert = "INSERT INTO products(name, price, image, category, quantity) VALUES('$product_name', '$product_price', '$product_image', '$product_category', '$product_quantity')";
        $upload = mysqli_query($conn, $insert);
        if ($upload) {
            move_uploaded_file($product_image_tmp_name, $product_image_folder);
            $popup_message = 'New product added successfully';
        } else {
            $popup_message = 'Could not add the product';
        }
    }
}

// Handle deleting a product
if ($is_admin && isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_query = "DELETE FROM products WHERE id = $delete_id";
    if (mysqli_query($conn, $delete_query)) {
        $popup_message = 'Product deleted successfully';
    } else {
        $popup_message = 'Failed to delete product';
    }
}

// Handle updating a product
if ($is_admin && isset($_POST['update_product'])) {
    $update_p_id = $_POST['update_p_id'];
    $update_p_name = $_POST['update_p_name'];
    $update_p_price = $_POST['update_p_price'];
    $update_p_category = $_POST['update_p_category'];
    $update_p_quantity = $_POST['update_p_quantity'];
    $update_p_image = $_FILES['update_p_image']['name'];
    $update_p_image_tmp_name = $_FILES['update_p_image']['tmp_name'];
    $update_p_image_folder = 'assets/' . $update_p_image;

    // Update query
    if (empty($update_p_image)) {
        $update_query = "UPDATE products SET name='$update_p_name', price='$update_p_price', category='$update_p_category', quantity='$update_p_quantity' WHERE id='$update_p_id'";
    } else {
        move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);
        $update_query = "UPDATE products SET name='$update_p_name', price='$update_p_price', image='$update_p_image', category='$update_p_category', quantity='$update_p_quantity' WHERE id='$update_p_id'";
    }

    if (mysqli_query($conn, $update_query)) {
        $popup_message = 'Product updated successfully';
    } else {
        $popup_message = 'Failed to update product';
    }
    

}

// Handle stock validation and checkout process
if (isset($_POST['checkout'])) {
    // Sample logic for reducing product quantity after checkout
    foreach ($_SESSION['cart'] as $cart_item) {
        $product_id = $cart_item['id'];
        $selected_quantity = $cart_item['quantity'];

        // Check stock quantity in the database
        $stock_query = "SELECT quantity FROM products WHERE id = $product_id";
        $result = mysqli_query($conn, $stock_query);
        $product_data = mysqli_fetch_assoc($result);

        if ($product_data['quantity'] >= $selected_quantity) {
            // Deduct the selected quantity from the stock
            $new_quantity = $product_data['quantity'] - $selected_quantity;
            $update_stock_query = "UPDATE products SET quantity = $new_quantity WHERE id = $product_id";
            mysqli_query($conn, $update_stock_query);
        } else {
            $popup_message = 'Insufficient stock for ' . $cart_item['name'];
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
   <title>Admin - Manage Products</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="style/style1.css">
   <style>
       .popup-message {
           position: fixed;
           top: 20px;
           right: 20px;
           background-color: #28a745; /* Green background */
           color: white; /* White text */
           padding: 15px;
           border-radius: 5px;
           box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
           z-index: 1000;
           display: flex;
           align-items: center;
           justify-content: space-between;
       }
       .popup-message i {
           margin-left: 10px;
           cursor: pointer;
       }
   </style>
</head>
<body>

<?php
if (!empty($popup_message)) {
    echo '<div class="popup-message"><span>' . $popup_message . '</span><i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i></div>';
}

// Include admin navbar
if ($is_admin) {
    include 'admin_navbar.php';
}
?>

<div class="container">

   <!-- Add Product Form (Only for admin) -->
   <?php if ($is_admin): ?>
   <section>
   <form action="add_cloths.php" method="post" class="add-product-form" enctype="multipart/form-data">
         <h3>Add a New Product</h3>
         <input type="text" name="p_name" placeholder="Enter the product name" class="box" required>
         <select name="product_category" class="box" required>
            <option value="" disabled selected>Select Category</option>
            <option value="Women">Women</option>
            <option value="Men">Men</option>
            <option value="Child">Child</option>
         </select>
         <input type="number" name="p_price" min="0" placeholder="Enter the product price" class="box" required>
         <input type="number" name="p_quantity" min="0" placeholder="Enter the product quantity" class="box" required style="display: block !important;">
         <input type="file" name="p_image" accept="image/png, image/jpg, image/jpeg" class="box" required>
         <input type="submit" value="Add the Product" name="add_product" class="btn">
      </form>
   </section>
   <?php endif; ?>

   <!-- Display Products Table -->
   <section class="display-product-table">
      <table>
         <thead>
            <tr>
               <th>Product Image</th>
               <th>Product Name</th>
               <th>Product Price</th>
               <th>Product Category</th>
               <th>Product Quantity</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
            <?php
               $select_products = mysqli_query($conn, "SELECT * FROM `products`");
               if(mysqli_num_rows($select_products) > 0){
                  while($row = mysqli_fetch_assoc($select_products)){
            ?>
            <tr>
               <td><img src="assets/<?php echo $row['image']; ?>" height="100" alt=""></td>
               <td><?php echo $row['name']; ?></td>
               <td>Rs. <?php echo $row['price']; ?>/-</td>
               <td><?php echo $row['category']; ?></td>
               <td><?php echo $row['quantity']; ?></td>
               <td>
                  <?php if ($is_admin): ?>
                  <a href="add_cloths.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this?');"><i class="fas fa-trash"></i> Delete</a>
                  <a href="add_cloths.php?edit=<?php echo $row['id']; ?>" class="option-btn"><i class="fas fa-edit"></i> Update</a>
                  <?php endif; ?>
               </td>
            </tr>
            <?php
                  }
               } else {
                  echo "<tr><td colspan='6' class='empty'>No products added</td></tr>";
               }
            ?>
         </tbody>
      </table>
   </section>

   <!-- Edit Product Form (Only visible to admin) -->
   <?php if ($is_admin && isset($_GET['edit'])): ?>
   <   <section class="edit-product-form">
      <?php
         $edit_id = $_GET['edit'];
         $edit_query = mysqli_query($conn, "SELECT * FROM products WHERE id = $edit_id");
         if (mysqli_num_rows($edit_query) > 0) {
            $fetch_edit = mysqli_fetch_assoc($edit_query);
      ?>
      <form action="add_cloths.php" method="post" enctype="multipart/form-data">
         <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id']; ?>">
         <h3>Update Product</h3>
         <input type="text" name="update_p_name" value="<?php echo $fetch_edit['name']; ?>" placeholder="Enter the product name" class="box" required>
         <select name="update_p_category" class="box" required>
            <option value="Women" <?php if ($fetch_edit['category'] == 'Women') echo 'selected'; ?>>Women</option>
            <option value="Men" <?php if ($fetch_edit['category'] == 'Men') echo 'selected'; ?>>Men</option>
            <option value="Child" <?php if ($fetch_edit['category'] == 'Child') echo 'selected'; ?>>Child</option>
         </select>
         <input type="number" name="update_p_price" value="<?php echo $fetch_edit['price']; ?>" placeholder="Enter the product price" class="box" required>
         <input type="number" name="update_p_quantity" value="<?php echo $fetch_edit['quantity']; ?>" placeholder="Enter the product quantity" class="box" required>
         <input type="file" name="update_p_image" accept="image/png, image/jpg, image/jpeg" class="box">
         <input type="submit" value="Update Product" name="update_product" class="btn">
         <a href="add_cloths.php" class="option-btn">Cancel</a>
      </form>
      <?php
         } else {
            echo '<p class="empty">No product selected for update</p>';
         }
      ?>
   </section>
   <?php endif; ?>
</div>

<script>
   // Handle close of popup message
   document.querySelectorAll('.popup-message i').forEach(icon => {
      icon.addEventListener('click', function () {
         this.parentElement.style.display = 'none';
      });
   });
</script>
</body>
</html>

