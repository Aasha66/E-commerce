<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style/style.css">
    <!-- icons link -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .content {
            text-align: center;
            padding: 80px 20px; /* Increased padding for better visibility */
            background-color: darkwhite; /* Dark background for contrast */
            overflow: hidden; /* Hide overflow for animation effect */
        }

        .scrolling-text {
            display: inline-block;
            white-space: nowrap; /* Prevent text from wrapping */
            font-size: 2.5em; /* Medium text size */
            font-weight: bold;
            color: #fff;
            background: linear-gradient(90deg, #ff5722, #ffc107, #ff5722);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5); /* Enhanced text shadow */
            animation: scroll-left-right 15s linear infinite;
        }

        .scrolling-text span {
            color: #ffc107; /* Highlight color for "Handmade" */
            font-size: 3em; /* Slightly larger font size for emphasis */
            text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.6); /* Enhanced shadow for "Handmade" */
        }

        @keyframes scroll-left-right {
            0% {
                transform: translateX(100%);
            }
            50% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(100%);
            }
        }

        .home-section {
            text-align: center;
            padding: 40px;
            background-color: #fff;
        }

        .home-section h2 {
            font-size: 2em; /* Medium text size */
            color: #333;
        }

        .home-section p {
            font-size: 1.2em; /* Medium text size */
            color: #666;
        }

        .home-buttons {
            margin-top: 20px;
        }

        .home-buttons a {
            text-decoration: none;
            color: #fff;
            background-color: #ff5722;
            padding: 12px 24px; /* Increased padding for better button size */
            margin: 8px; /* Adjusted margin */
            border-radius: 5px;
            font-size: 1em;
            transition: background-color 0.3s ease;
            display: inline-block;
        }

        .home-buttons a:hover {
            background-color: #e64a19;
        }

        footer {
            text-align: center;
            padding: 20px;
            background-color: #333;
            color: #fff;
        }

        footer a {
            color: #fff;
            text-decoration: none;
            margin: 0 10px;
        }

        footer a:hover {
            text-decoration: underline;
        }

        footer .footer-copyright {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <?php include('navbar.php'); ?>

    <div class="content">
        <div class="scrolling-text">
            Nepali <span>Handmade</span><br>Product For You !
        </div>
    </div>

    <section class="home-section">
        <h2>For more updates and Information</h2>
        <p>Check out our latest products and Contact us.</p>
        <div class="home-buttons">
            <a href="items.php">Shop Now</a>
            <a href="contact.php">Contact Us</a>
        </div>
    </section>

    <!-- Uncomment and complete the footer section as needed -->
    <!-- 
    <footer>
        <ul class="footer-icons">
            <li><a href="https://www.facebook.com/"><ion-icon name="logo-facebook"></ion-icon></a></li>
            <li><a href="https://www.instagram.com/"><ion-icon name="logo-instagram"></ion-icon></a></li>
            <li><a href="https://www.youtube.com/"><ion-icon name="logo-youtube"></ion-icon></a></li>
            <li><a href="https://www.twitter.com/"><ion-icon name="logo-twitter"></ion-icon></a></li>
        </ul>

        <div class="footer-copyright">
            <p>&copy; CCC. All rights reserved.</p>
        </div>
    </footer> -->
    
    <?php include('footer.php'); ?>

</body>

</html>
