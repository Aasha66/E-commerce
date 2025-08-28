<?php
session_start();
@include 'connect.php';

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header('Location: login.php'); // Redirect to login page if not logged in
    exit;
}

// Check if logged-in user is admin
$is_admin = ($_SESSION['email'] === 'admin123@gmail.com');

// Rest of the existing code...
if ($is_admin && isset($_POST['add_product'])) {
   $p_name = $_POST['p_name'];
   $p_price = $_POST['p_price'];
   $p_category = $_POST['product_category']; // Get product category
   $p_image = $_FILES['p_image']['name'];
   $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
   $p_image_folder = 'assets/'.$p_image;

   $insert_query = mysqli_query($conn, "INSERT INTO `products`(name, price, category, image) VALUES('$p_name', '$p_price', '$p_category', '$p_image')") or die('query failed');

   if($insert_query){
      move_uploaded_file($p_image_tmp_name, $p_image_folder);
      $message[] = 'Product added successfully!';
   }else{
      $message[] = 'Failed to add product.';
   }
}

// Handle delete product (only admin)
if ($is_admin && isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $delete_query = mysqli_query($conn, "DELETE FROM `products` WHERE id = $delete_id") or die('query failed');
   if($delete_query){
      header('Location: products.php');
      $message[] = 'Product has been deleted';
   }else{
      header('Location: products.php');
      $message[] = 'Product could not be deleted';
   }
}

// Handle update product (only admin)
if ($is_admin && isset($_POST['update_product'])) {
   $update_p_id = $_POST['update_p_id'];
   $update_p_name = $_POST['update_p_name'];
   $update_p_price = $_POST['update_p_price'];
   $update_p_category = $_POST['update_p_category']; // Get product category
   $update_p_image = $_FILES['update_p_image']['name'];
   $update_p_image_tmp_name = $_FILES['update_p_image']['tmp_name'];
   $update_p_image_folder = 'assets/'.$update_p_image;

   $update_query = mysqli_query($conn, "UPDATE `products` SET name = '$update_p_name', price = '$update_p_price', category = '$update_p_category', image = '$update_p_image' WHERE id = '$update_p_id'");

   if($update_query){
      move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);
      $message[] = 'Product updated successfully';
      header('Location: products.php');
   }else{
      $message[] = 'Product could not be updated';
      header('Location: products.php');
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shopping</title>
   <!-- Font Awesome CDN link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <!-- Custom CSS file link -->
   <link rel="stylesheet" href="style/style1.css">
</head>
<body>
   
<?php
if(isset($message)){
   foreach($message as $message){
      echo '<div class="message"><span>'.$message.'</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
   }
}
?>

<?php include 'header.php'; ?>

<div class="container">

   <!-- Add Product Form (Visible only to admin) -->
   <?php if ($is_admin): ?>
   <section>
      <form action="" method="post" class="add-product-form" enctype="multipart/form-data">
         <h3>Add a New Product</h3>
         <input type="text" name="p_name" placeholder="Enter the product name" class="box" required>
         <!-- Product Category Dropdown -->
         <select name="product_category" class="box" required>
            <option value="" disabled selected>Select Category</option>
            <option value="Women">Women</option>
            <option value="Men">Men</option>
            <option value="Child">Child</option>
         </select>
         <input type="number" name="p_price" min="0" placeholder="Enter the product price" class="box" required>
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
               <th>Product Category</th> <!-- Added column for category -->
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
               <td><?php echo $row['category']; ?></td> <!-- Display category -->
               <td>
                  <?php if ($is_admin): ?>
                  <a href="products.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this?');"><i class="fas fa-trash"></i> Delete</a>
                  <a href="products.php?edit=<?php echo $row['id']; ?>" class="option-btn"><i class="fas fa-edit"></i> Update</a>
                  <?php endif; ?>
               </td>
            </tr>
            <?php
                  }
               }else{
                  echo "<tr><td colspan='5' class='empty'>No products added</td></tr>";
               }
            ?>
         </tbody>
      </table>
   </section>

   <!-- Edit Product Form (Only visible to admin) -->
   <?php if ($is_admin && isset($_GET['edit'])): ?>
   <section class="edit-form-container">
      <?php
         $edit_id = $_GET['edit'];
         $edit_query = mysqli_query($conn, "SELECT * FROM `products` WHERE id = $edit_id");
         if(mysqli_num_rows($edit_query) > 0){
            while($fetch_edit = mysqli_fetch_assoc($edit_query)){
      ?>
      <form action="" method="post" enctype="multipart/form-data">
         <img src="assets/<?php echo $fetch_edit['image']; ?>" height="200" alt="">
         <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id']; ?>">
         <input type="text" class="box" required name="update_p_name" value="<?php echo $fetch_edit['name']; ?>">
         <input type="number" min="0" class="box" required name="update_p_price" value="<?php echo $fetch_edit['price']; ?>">
         <input type="text" class="box" required name="update_p_category" value="<?php echo $fetch_edit['category']; ?>"> <!-- Add category field -->
         <input type="file" class="box" name="update_p_image" accept="image/png, image/jpg, image/jpeg">
         <input type="submit" value="Update the Product" name="update_product" class="btn">
         <input type="reset" value="Cancel" id="close-edit" class="option-btn">
      </form>
      <?php
               }
            }
            echo "<script>document.querySelector('.edit-form-container').style.display = 'flex';</script>";
      ?>
   </section>
   <?php endif; ?>

</div>

<!-- Custom JS file link -->
<script src="js/script.js"></script>

</body>
</html>
