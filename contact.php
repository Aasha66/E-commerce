<?php
@include 'connect.php';
session_start();

// Check if the user is logged in by verifying session
if (!isset($_SESSION['email'])) {
    // If user is not logged in, redirect to login page
    header('Location: login.php');
    exit;
}

// Fetch logged-in user details from the database
$user_email = $_SESSION['email'];
$user_query = mysqli_query($conn, "SELECT * FROM `user_tbl` WHERE email = '$user_email'");

if (mysqli_num_rows($user_query) > 0) {
    $user_data = mysqli_fetch_assoc($user_query);
    $user_name = $user_data['name'];
    $user_phone = $user_data['phone_no']; // Assuming the 'phone_no' field exists in the `user_tbl` table
} else {
    // If user data is not found, set empty values
    $user_name = '';
    $user_phone = '';
}

// Handle form submission
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $length = mysqli_real_escape_string($conn, $_POST['length']);
    $width = mysqli_real_escape_string($conn, $_POST['width']);
    $sleeves = mysqli_real_escape_string($conn, $_POST['sleeves']);
    $size = mysqli_real_escape_string($conn, $_POST['size']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Handle multiple design selections
    $design_images = isset($_POST['design_image']) ? $_POST['design_image'] : array();
    $design_image_string = implode(',', $design_images);

    // Combine measurements
    $measurements = "Length: $length cm, Width: $width cm, Sleeves: $sleeves cm";

    // Insert data into the database
    $insert_query = "INSERT INTO `custom_orders` (name, phone, design_image, measurements, size, message) 
                     VALUES ('$name', '$phone', '$design_image_string', '$measurements', '$size', '$message')";

    if (mysqli_query($conn, $insert_query)) {
        $success_message = "Your custom order has been sent successfully!";
    } else {
        $error_message = "Failed to send your custom order. Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Order Form</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            padding: 20px;
        }

        form {
            max-width: 600px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input, 
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-group input[type="file"] {
            padding: 5px;
        }

        .btn {
            background-color: #28a745;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: block;
            width: 100%;
        }

        .btn:hover {
            background-color: #218838;
        }

        .message {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
        }

        .error-message {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
        }
        .design-selection, .measurements, .size-selection {
            margin-bottom: 30px;
        }
        .design-image-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
        }
        .design-option {
            position: relative;
        }
        .design-option img {
            width: 100%;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        .design-option input[type="checkbox"] {
            display: none;
        }
        .design-option .checkmark {
            position: absolute;
            top: 10px;
            right: 10px;
            height: 25px;
            width: 25px;
            background-color: #fff;
            border-radius: 50%;
            border: 2px solid #4CAF50;
            transition: all 0.3s ease;
        }
        .design-option input[type="checkbox"]:checked + label img {
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        .design-option input[type="checkbox"]:checked + label .checkmark {
            background-color: #4CAF50;
        }
        .measurement-inputs {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }
        .measurement-item {
            flex: 1;
            position: relative;
        }
        .measurement-item input {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            transition: border-color 0.3s ease;
        }
        .measurement-item input:focus {
            border-color: #4CAF50;
            outline: none;
        }
        .measurement-item .unit {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }
        .size-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .size-option {
            flex: 1;
            min-width: 60px;
        }
        .size-option input[type="radio"] {
            display: none;
        }
        .size-label {
            display: block;
            text-align: center;
            padding: 10px;
            background-color: #f0f0f0;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .size-option input[type="radio"]:checked + .size-label {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Include Navbar -->
    <?php include('navbar.php'); ?>

    <?php
    if (isset($success_message)) {
        echo '<div class="message">' . $success_message . '</div>';
    }

    if (isset($error_message)) {
        echo '<div class="error-message">' . $error_message . '</div>';
    }
    ?>

    <h1>Custom Order Form</h1>

    <form action="contact.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Name</label>
            <!-- Pre-fill name field with logged-in user data -->
            <input type="text" id="name" name="name" value="<?= $user_name ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <!-- Pre-fill phone field with logged-in user data -->
            <input type="text" id="phone" name="phone" value="<?= $user_phone ?>" required>
        </div>
        <div class="form-group design-selection">
            <h3>Select Design</h3>
            <div class="design-image-grid">
                <?php
                $designs = ['fa.jpeg', 'rp.jpeg', 'for women/ccf.jpeg', 'for men/jk.jpeg', 'for men/wlt.jpeg'];
                foreach ($designs as $index => $design) {
                    echo "<div class='design-option'>
                            <input type='checkbox' name='design_image[]' id='design$index' value='$design'>
                            <label for='design$index'>
                                <img src='assets/imgcat/$design' alt='Design $index'>
                                <span class='checkmark'></span>
                            </label>
                          </div>";
                }
                ?>
            </div>
        </div>
        <div class="form-group measurements">
            <h3>Measurements</h3>
            <div class="measurement-inputs">
                <div class="measurement-item">
                    <label for="length">Length</label>
                    <input type="number" id="length" name="length" min="0" step="0.1" required>
                    <span class="unit">cm</span>
                </div>
                <div class="measurement-item">
                    <label for="width">Width</label>
                    <input type="number" id="width" name="width" min="0" step="0.1" required>
                    <span class="unit">cm</span>
                </div>
                <div class="measurement-item">
                    <label for="sleeves">Sleeves</label>
                    <input type="number" id="sleeves" name="sleeves" min="0" step="0.1" required>
                    <span class="unit">cm</span>
                </div>
            </div>
        </div>
        <div class="form-group size-selection">
            <h3>Size</h3>
            <div class="size-options">
                <?php
                $sizes = ['XS', 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL'];
                foreach ($sizes as $size) {
                    echo "<label class='size-option'>
                            <input type='radio' name='size' value='$size' required>
                            <span class='size-label'>$size</span>
                          </label>";
                }
                ?>
            </div>
        </div>
        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4"></textarea>
        </div>
        <button type="submit" name="submit" class="btn">Send Custom Order</button>
    </form>

    <!-- Optionally include Footer -->
    <?php include('footer.php'); ?>

</body>

</html>
