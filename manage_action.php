<?php
// Include database connection
@include 'connect.php';

// Check if the "Delete Selected" button was pressed and product_ids are selected
if (isset($_POST['delete_selected']) && !empty($_POST['product_ids'])) {
    // Get the selected product IDs
    $product_ids = $_POST['product_ids'];
    
    // Convert the array of IDs into a comma-separated string for the SQL query
    $ids = implode(",", $product_ids);
    
    // SQL query to delete the selected products
    $sql = "DELETE FROM products WHERE id IN ($ids)";
    
    // Execute the query
    if ($conn->query($sql) === TRUE) {
        echo "Selected products deleted successfully!";
    } else {
        echo "Error deleting products: " . $conn->error;
    }
    
    // Redirect back to manage_category.php after deletion
    header("Location: manage_category.php?category=All");
    exit();
} else {
    echo "No products selected for deletion.";
}

// Close the database connection
$conn->close();
?>
