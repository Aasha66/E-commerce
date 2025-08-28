<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khalti Payment Integration</title>

    <!-- bootstrap css -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
  <body class="m-4">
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

        // Fetch latest order data
        $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE email = '$user_email' ORDER BY id DESC LIMIT 1");
        $order_data = mysqli_fetch_assoc($order_query);

        $total_products = $order_data['total_products'];

        // Create a more descriptive order name
        $placed_on = isset($_POST['placed_on']) ? $_POST['placed_on'] : '';


      $amount = floatval($order_data['total_price']);

      // Ensure amount is within the valid range
      if ($amount < 10.0) {
          $amount = 10.0;
      } elseif ($amount > 100000.0) {
          $amount = 100000.0;
      }
      ?>

    <h1 class="text-center">Khalti Payment Integration</h1>
    <div class="d-flex justify-content-center mt-3">
        <form class="row g-3 w-50 mt-4" action="payment-request.php" method="POST">
            <label for="">Product Details:</label>
            <div class="col-md-6">
                <label for="inputAmount4" class="form-label">Amount</label>
                <input type="text" class="form-control" id="inputAmount4" name="inputAmount4" value="<?php echo number_format($amount, 2); ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="inputPurchasedOrderId4" class="form-label">Purchased Order Id</label>
                <input type="text" class="form-control" id="inputPurchasedOrderId4" name="inputPurchasedOrderId4" value="<?php echo $order_data['id']; ?>" readonly>
            </div>
            <div class="col-12">
                <label for="inputPurchasedOrderName" class="form-label">Purchased Order Name</label>
                <input type="text" class="form-control" id="inputPurchasedOrderName" name="inputPurchasedOrderName" value="<?php echo $order_data['total_products'];?>" readonly>
            </div>
            <label for="">Customer Details:</label>
            <div class="col-12">
                <label for="inputName" class="form-label">Name</label>
                <input type="text" class="form-control" id="inputName" name="inputName" value="<?php echo $user_data['name']; ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="inputEmail" class="form-label">Email</label>
                <input type="text" class="form-control" id="inputEmail" name="inputEmail" value="<?php echo $user_data['email']; ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="inputPhone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="inputPhone" name="inputPhone" value="<?php echo $user_data['phone_no']; ?>" readonly>
            </div>
            <div class="col-12">
                <button type="submit" name="submit" class="btn btn-primary">Pay with khalti</button>
            </div>
        </form>
    </div>
</body>

</html>