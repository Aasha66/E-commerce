<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <style>
        /* Styling for the navigation bar */
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            background-color: #333;
        }

        nav .logo {
            height: 50px;
        }

        nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        nav ul li {
            margin: 0 15px;
        }

        nav ul li a.nav-link {
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        /* Hover effect for navigation links */
        nav ul li a.nav-link:hover {
            background-color: #555;
            color: #fff;
        }

        nav .button {
            background-color: #f04e31;
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* Hover effect for the logout button */
        nav .button:hover {
            background-color: #ff725e;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav>
    <a href="home.php">
        <img src="assets/logo/ccclogo.png" alt="Logo" class="logo">
    </a>
    <ul>
        <li><a href="home.php" class="nav-link">Home</a></li>
        <li><a href="items.php" class="nav-link">Products</a></li>
        <li><a href="about.php" class="nav-link">About Us</a></li>
        <li><a href="feedback.php" class="nav-link">Feedback</a></li>
    </ul>
    <a href="login.php"><button class="button">Log Out</button></a>
</nav>

</body>
</html>
