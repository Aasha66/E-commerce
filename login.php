<?php
session_start();
@include 'connect.php';

if(isset($_POST['login'])){
   $email = $_POST['email'];
   $password = $_POST['password'];

   // Admin login check
   if($email == 'admin123@gmail.com' && $password == 'admin123'){
      $_SESSION['email'] = $email;
      $_SESSION['is_admin'] = true; // Set admin flag
      header('Location: Admin_Home.php');
   } else {
      // Non-admin user
      $_SESSION['email'] = $email; // Save user email
      $_SESSION['is_admin'] = false; // Non-admin user
      header('Location: home.php');
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    
    <!-- Icons link -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Lato", sans-serif;
        }

        body {
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .form-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 80%;
            max-width: 900px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .container {
            display: flex;
            width: 100%;
            flex-direction: row;
            justify-content: space-between;
        }

        .column {
            flex: 1;
            padding: 40px;
        }

        .h2-column {
            background-color: #f7f7f7;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .h2-column h1 {
            font-size: 36px;
            color: #3498db;
            margin-bottom: 10px;
        }

        .h2-column p {
            font-size: 18px;
            color: #333;
        }

        .form-column {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .input-box {
            position: relative;
            width: 100%;
            margin-bottom: 15px;
        }

        .input-box input {
            width: 100%;
            padding: 10px 35px;
            font-size: 14px;
            border: 1px solid #333;
            border-radius: 5px;
        }

        .input-box .icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background-color: #3498db;
            border: none;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .register-link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .register-link a {
            color: #3498db;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .h2-column, .form-column {
                width: 100%;
                padding: 20px;
            }

            .form-column {
                border-left: none;
                border-top: 1px solid #e0e0e0;
            }

            h2 {
                font-size: 20px;
            }

            .h2-column h1 {
                font-size: 30px;
            }

            .h2-column p {
                font-size: 16px;
            }

            .btn {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="container">
            <!-- Left side with the text -->
            <div class="column h2-column">
                <h1>Crochet</h1>
                <p>Wrap in Craft, Savor the Art!</p><br>
            </div>

            <!-- Right side with the login form -->
            <div class="column form-column">
                <h2>Login</h2>
                <form action="" method="post">
                    <div class="input-box">
                        <span class="icon"><ion-icon name="mail-outline"></ion-icon></span>
                        <input type="email" name="email" required placeholder="Enter Email">
                    </div>

                    <div class="input-box">
                        <span class="icon"><ion-icon name="lock-closed-outline"></ion-icon></span>
                        <input type="password" name="password" required placeholder="Enter Password">
                    </div>

                    <div class="input-box">
                        <input type="submit" name="login" class="btn" value="Login">
                    </div>

                    <div class="register-link">
                        <p>Don't have an account? <a href="register.php">Sign up</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Ionicons JS -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
