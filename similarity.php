<?php
// Include database connection
@include 'connect.php';
session_start();

if (isset($_GET['product_id'])) {
    $product_id = (int)$_GET['product_id'];
    
    // Fetch the current product's category
    $sql = "SELECT category FROM products WHERE id = $product_id LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $category = $product['category'];

        // Fetch similar products based on category, excluding the current product
        $similarProductsQuery = "SELECT id, name, price, image FROM products WHERE category = '$category' AND id != $product_id LIMIT 5";
        $similarProductsResult = $conn->query($similarProductsQuery);
        
        $similarProducts = [];
        if ($similarProductsResult && $similarProductsResult->num_rows > 0) {
            while ($row = $similarProductsResult->fetch_assoc()) {
                $similarProducts[] = $row;
            }
        }
        
        echo json_encode($similarProducts);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}
