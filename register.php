<?php
include 'connect.php';
$message = []; // Initialize the message array

if(isset($_POST['submit'])){
  $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $phone_no = $_POST["phone_no"];
    $gender = $_POST["gender"];

//check connection to the database
    $conn =new mysqli("localhost","root","","ccc");

 // Check if user already exists
$select = mysqli_query($conn, "SELECT * FROM `user_tbl` WHERE email = '$email'") or die('query failed');

if(mysqli_num_rows($select) > 0){
   $message[] = 'User already exists!';
} else {
   // Insert new user into database
   mysqli_query($conn,"INSERT INTO user_tbl (name, email, password, phone_no, gender) VALUES ('$name', '$email', '$password', '$phone_no', '$gender')") or die('query failed');

   $message[] = 'Registered successfully!';
   // Instead of redirecting immediately, display the message
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <title>Register</title>
   <style>
      body {
         margin: 0;
         padding: 0;
         background-color: #f2f2f2;
         font-family: "Lato", sans-serif;
      }

      .form-container {
         width: 350px;
         margin: 50px auto;
         background-color: #fff;
         padding: 20px;
         border-radius: 10px;
         box-shadow: 0px 0px 10px #ccc;
         display: flex;
         flex-direction: column;
         align-items: center;
      }

      h3 {
         margin: 0 0 20px 0;
         text-align: center;
         text-transform: uppercase;
      }

      p {
         text-align: center;
      }

      .box {
         display: block;
         width: 100%;
         padding: 10px;
         margin-bottom: 20px;
         border: 1px solid #ccc;
         border-radius: 5px;
         box-sizing: border-box;
         font-size: 16px;
      }

      .btn {
         display: block;
         margin: 0 auto;
         width: 40%;
         padding: 10px;
         margin-top: 20px;
         background-color: #3e838e;
         color: #fff;
         border: none;
         border-radius: 10px;
         font-size: 16px;
         cursor: pointer;
      }

      .btn:hover {
         background-color:  #47474b;
      }

      .message {
         display: block;
         width: 100%;
         padding: 10px;
         margin-bottom: 20px;
         background-color: #f44336;
         color: #fff;
         text-align: center;
         font-size: 16px;
         cursor: pointer;
      }

      .success {
         background-color: #4CAF50; /* Green background for success */
      }

      /* Radio button styling */
      label {
         display: inline-block;
         margin-right: 10px;
      }

      input[type="radio"] {
         display: inline-block;
         margin-right: 5px;
      }
   </style>
</head>

<body>
   <?php
   if (isset($message)) {
      foreach ($message as $msg) {
         $class = (strpos($msg, 'successfully') !== false) ? 'message success' : 'message';
         echo '<div class="' . $class . '" onclick="this.remove();">' . $msg . '</div>';
      }
   }
   ?>

   <div class="form-container">
      <form action="" method="post">
         <h3 style="color:green;">Register Now</h3>
         <input type="text" name="name" required placeholder="Enter full name" class="box">
         <input type="email" name="email" required placeholder="Enter email" class="box">
         <input type="password" name="password" required placeholder="Enter password" class="box">
         <input type="tel" name="phone_no" required placeholder="Enter phone number" class="box" 
                pattern="[0-9]{10}" maxlength="10" title="Phone number must be exactly 10 digits">
         <label for="gender">Gender:</label>
         <input type="radio" id="male" name="gender" value="male" required>
         <label for="male">Male</label>
         <input type="radio" id="female" name="gender" value="female">
         <label for="female">Female</label>
         <input type="radio" id="other" name="gender" value="other">
         <label for="other">Other</label> 
         <br><input type="submit" name="submit" class="btn" value="Register now" >
         
        <p>Already have an account? <a href="login.php">Login now</a></p>
   </form>

</div>

<script>
   // Redirect after 3 seconds if registration is successful
   const successMessage = document.querySelector('.message.success');
   if (successMessage) {
      setTimeout(() => {
         window.location.href = 'login.php';
      }, 3000); // Redirect to login.php after 3 seconds
   }
</script>
</body>
</html>
