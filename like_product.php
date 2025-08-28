<?php
session_start();
include 'connect.php';

$response = ['success' => false, 'message' => ''];

if (isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $user_ip = $_SERVER['REMOTE_ADDR'];

    // Check if this IP has already liked this product
    $stmt = $conn->prepare("SELECT * FROM user_likes WHERE user_ip = ? AND product_id = ?");
    $stmt->bind_param("si", $user_ip, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        // User hasn't liked this product yet
        $stmt = $conn->prepare("INSERT INTO user_likes (user_ip, product_id) VALUES (?, ?)");
        $stmt->bind_param("si", $user_ip, $product_id);
        $stmt->execute();

        // Increment likes count in products table
        $conn->query("UPDATE products SET likes = likes + 1 WHERE id = $product_id");

        $response['success'] = true;
        $response['message'] = 'Product liked successfully!';
    } else {
        $response['message'] = 'You have already liked this product!';
    }
} else {
    $response['message'] = 'Invalid request.';
}

echo json_encode($response);

// After updating likes, calculate and update the popularity score
include 'calculate_popularity.php';
?>
