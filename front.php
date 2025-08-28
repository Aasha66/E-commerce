<?php
include 'connect.php';
session_start();
if(isset($_POST['login']))
{
    $email=$_POST['email'];
    $password=$_POST['password'];

    $conn =new mysqli("localhost","root","","ccc");
    if($conn->connect_error)
    {
        die("Connection Error");
    }
    $sql="select * from admin_tbl where email='$email' and password='$password'";
    $result=$conn->query($sql);
    if($result->num_rows>0)
    {
        $row=$result->fetch_assoc();
        $_SESSION['user']=$email;
        header("Location: home.php");
        exit; // add this line to stop executing the script after the redirect
    }
    else
    {
        $message = "Invalid Email or password";
    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <title>front</title>
  
   <!-- icons link -->
   <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
   <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
   <style>
      
* {
   font-family: "Lato", sans-serif;
   margin: 0;
   padding: 0;
   box-sizing: border-box;
   outline: none;
   border: none;
   text-decoration: none;
}

body {
   background-color: #fff;
}

.container {
   padding: 20px;
   margin: 0 auto;
   max-width: 1200px;
   /* padding-bottom:10px; */
   display: flex;
   flex-direction: row;
   align-items: center;
   justify-content: center;
   border-radius:10px;
   box-shadow: 0 5px 10px rgba(0, 0, 0, .1);
   background-color: #f2f2f2;
}

/* making two columns in the container  */
.column {
   flex:1;
   padding: 40px;
   padding-top: 0px;
}

.h2-column {
   flex-direction:column;
   text-align: center;
   justify-content: center;
}

.h2-column h1 {
   color: #318216;
   font-size: 70px;
   font-weight: bold;
   text-align: left;
   justify-content: center;
}

.h2-column p {
   font-size: 30px;
   text-align: left;
   justify-content: center;
   color: black;
}

.form-column {
   text-align: center;
}

.form-container {
   min-height: 100vh;
   display: flex;
   align-items: center;
   justify-content: right;
   padding-bottom: 215px;
   margin: 20px;
}

form {
   display: inline-block;
   text-align: left;
   width: 400px;
   border-radius: 5px;
   border: 2px solid #333;
   padding: 50px;
   text-align: center;
   background-color: #fff;
}

form h3 {
   font-size: 30px;
   margin-bottom: 10px;
   text-transform: uppercase;
   color: #333;
}

form .box {
   width: 100%;
   border-radius: 5px;
   border: 2px solid #333;
   padding: 12px 14px;
   font-size: 18px;
   margin: 10px 0;
}

form p {
   margin-top: 20px;
   font-size: 20px;
   color: #333;
}

form p a {
   color: #e74c3c;
}

form p a:hover {
   text-decoration: underline;
}

.message {
   position: sticky;
   top: 0;
   left: 0;
   right: 0;
   padding: 15px 10px;
   background-color: #fff;
   text-align: center;
   z-index: 1000;
   box-shadow: 0 5px 10px rgba(0, 0, 0, .1);
   color: #333;
   font-size: 20px;
   text-transform: capitalize;
   cursor: pointer;
}

.btn {
   display: inline-block;
   padding: 10px 30px;
   cursor: pointer;
   font-size: 18px;
   color: #fff;
   border-radius: 5px;
   text-transform: capitalize;
   background-color: #3498db;
   margin-top: 10px;
}

.btn:hover {
   background-color: #333;
}

.container .heading {
   text-align: center;
   margin-bottom: 20px;
   font-size: 40px;
   text-transform: uppercase;
   color: #333;
}

      </style>

</head>
<body>
   <div class="form-container"> 
      <section class="home-section" id="home">
         <div class="container"> 
            <div class="column h2-column">
               <h1>Crochet</h1>
               <p>Wrap in Craft, Savor the Art !</p><br>
            </div>
            <div class="column form-column">
               <?php
                  if(isset($message)){
                     echo '<div class="message">'.$message.'</div>';
                  }
               ?>
               <div class="form-container">
                  <form action="" method="post">
                     <h3>login now</h3>
                     <input type="email" name="email" required placeholder="enter email" class="box">
                     <input type="password" name="password" required placeholder="enter password" class="box">
                     <input type="submit" name="login" class="btn" value="login">
                     <p>don't have an account? <a href="register.php">sign up</a></p>
                  </form>
               </div>
            </div>
         </div>
      </section> 
   </div>
</body>
</html>

