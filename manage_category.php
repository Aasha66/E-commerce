<?php
// Include database connection
@include 'connect.php';

// Start session to check if the user is logged in as admin
session_start();

// Ensure the user is logged in as admin
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin123@gmail.com') {
    header('Location: login.php'); // Redirect to login if not admin
    exit;
}

// Handle category filter
$category_filter = isset($_GET['category']) ? $_GET['category'] : 'All';

// Query to fetch products based on the selected category
if ($category_filter === 'All') {
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
} else {
    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->bind_param("s", $category_filter);
    $stmt->execute();
    $result = $stmt->get_result();
}

// For cases where category filter is 'All'
if (!isset($stmt)) {
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Product Categories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .category-box {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            margin: 5px;
            transition: background-color 0.3s ease;
        }
        .category-box:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        img {
            max-width: 100px;
            max-height: 100px;
            border-radius: 5px;
            transition: transform 0.2s;
        }
        img:hover {
            transform: scale(1.1);
        }
        .action-btn {
            padding: 5px 10px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }
        .action-btn:hover {
            background-color: #0056b3;
        }
        .action-btn.delete {
            background-color: red;
        }
        .action-btn.delete:hover {
            background-color: darkred;
        }
        .missing-image {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Include the admin navigation bar -->
<?php include 'admin_navbar.php'; ?>

<!-- Filter products by category -->
<a href="manage_category.php?category=All" class="category-box">All</a>
<a href="manage_category.php?category=Women" class="category-box">Women</a>
<a href="manage_category.php?category=Men" class="category-box">Men</a>
<a href="manage_category.php?category=Child" class="category-box">Child</a>

<!-- Display Products with Edit, Delete, and Update options -->
<h2>Products List (Category: <?= htmlspecialchars($category_filter) ?>)</h2>
<form method="POST" action="manage_actions.php">
    <table>
        <tr>
            <th>Select</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Set the path to the image
                $imagePath = 'assets/' . htmlspecialchars($row['image']);
                $imageAlt = htmlspecialchars($row['name']);

                // Check if the image file exists
                if (file_exists($imagePath)) {
                    echo "<tr>
                            <td><input type='checkbox' name='product_ids[]' value='" . htmlspecialchars($row['id']) . "'></td>
                            <td>" . htmlspecialchars($row['name']) . "</td>
                            <td>" . htmlspecialchars($row['price']) . "</td>
                            <td>" . htmlspecialchars($row['category']) . "</td>
                            <td><img src='" . htmlspecialchars($imagePath) . "' alt='" . $imageAlt . "'></td>
                            <td>
                                <a href='edit_product.php?id=" . htmlspecialchars($row['id']) . "' class='action-btn'>Edit</a> |
                                <a href='delete_product.php?id=" . htmlspecialchars($row['id']) . "' class='action-btn delete' onclick='return confirm(\"Are you sure you want to delete this product?\");'>Delete</a>
                            </td>
                          </tr>";
                } else {
                    echo "<tr>
                            <td><input type='checkbox' name='product_ids[]' value='" . htmlspecialchars($row['id']) . "'></td>
                            <td>" . htmlspecialchars($row['name']) . "</td>
                            <td>" . htmlspecialchars($row['price']) . "</td>
                            <td>" . htmlspecialchars($row['category']) . "</td>
                            <td><span class='missing-image'>Image not found!</span></td>
                            <td>
                                <a href='edit_product.php?id=" . htmlspecialchars($row['id']) . "' class='action-btn'>Edit</a> |
                                <a href='delete_product.php?id=" . htmlspecialchars($row['id']) . "' class='action-btn delete' onclick='return confirm(\"Are you sure you want to delete this product?\");'>Delete</a>
                            </td>
                          </tr>";
                }
            }
        } else {
            echo "<tr><td colspan='6'>No products found</td></tr>";
        }
        ?>
    </table>

    <button type="submit" name="delete_selected" class="action-btn">Delete Selected</button>
</form>

</body>
</html>

<?php
$conn->close();
?>
