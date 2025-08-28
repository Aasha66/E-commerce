<?php
@include 'connect.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details
if ($product_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
} else {
    die("Invalid product ID.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $price = isset($_POST['price']) ? $_POST['price'] : '';
    $category = isset($_POST['category']) ? $_POST['category'] : '';
    
    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image']['name'];
        $imageTmpPath = $_FILES['image']['tmp_name'];
        $uploadDir = 'assets/imgcat';
        $uploadPath = $uploadDir . basename($image);
        
        if (move_uploaded_file($imageTmpPath, $uploadPath)) {
            // Update product in the database
            $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ?, image = ? WHERE id = ?");
            $stmt->bind_param("ssdsi", $name, $price, $category, $image, $product_id);
            $stmt->execute();
            
            echo "Product updated successfully.";
        } else {
            echo "Failed to upload image.";
        }
    } else {
        // Update product without changing the image
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ? WHERE id = ?");
        $stmt->bind_param("ssdi", $name, $price, $category, $product_id);
        $stmt->execute();
        
        echo "Product updated successfully.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        form {
            background-color: #fff;
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #666;
        }
        input[type="text"],
        input[type="file"],
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button[type="submit"]:hover {
            background-color: #45a049;
        }
        img {
            max-width: 100%;
            height: auto;
            margin-bottom: 15px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <h1>Edit Product</h1>
    <form method="POST" enctype="multipart/form-data">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        
        <label for="price">Price:</label>
        <input type="text" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
        
        <label for="category">Category:</label>
        <select id="category" name="category" required>
            <option value="Women" <?php if ($product['category'] === 'Women') echo 'selected'; ?>>Women</option>
            <option value="Men" <?php if ($product['category'] === 'Men') echo 'selected'; ?>>Men</option>
            <option value="Child" <?php if ($product['category'] === 'Child') echo 'selected'; ?>>Child</option>
        </select>
        
        <label for="image">Image:</label>
        <input type="file" id="image" name="image">
        
        <?php if (!empty($product['image'])): ?>
            <img src="assets/imgcat<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
        <?php endif; ?>
        
        <button type="submit">Update Product</button>
    </form>
</body>
</html>