<?php
// Include the database connection
@include 'connect.php';

// Get the product ID from the URL
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // SQL to delete the product
    $sql = "DELETE FROM products WHERE id = $product_id";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        echo "Product deleted successfully!";
        header("Location: manage_category.php?category=All"); // Redirect to manage category page after deletion
    } else {
        echo "Error deleting product: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}

// Close the connection
$conn->close();
?>
