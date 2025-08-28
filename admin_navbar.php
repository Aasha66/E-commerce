<nav class="navbar">
    <a href="admin_home.php"><img src="assets/logo/ccclogo.png" alt="Logo" class="logo"></a>
    <ul class="nav-links">
        <li><a href="admin_home.php">Home</a></li>
        <li><a href="add_cloths.php">Add Cloths</a></li>
        <li><a href="orders.php">Orders</a></li>
        <li><a href="custom_order_details.php">Custom Orders Details</a></li> <!-- Added link -->
        <li><a href="manage_category.php">Manage_Category</a></li> <!-- Updated link -->
        <li><a href="view_feedbacks.php">View Feedbacks</a></li>
        <li><a href="about.php">About Us</a></li>
    </ul>
    <a href="login.php"><button class="logout-button">Log Out</button></a>
</nav>

<!-- CSS Styling -->
<style>
/* Navbar container */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #333;
    padding: 10px 20px;
    font-family: Arial, sans-serif;
}

/* Logo Styling */
.logo {
    height: 50px;
    width: auto;
}

/* Navigation links */
.nav-links {
    display: flex;
    list-style: none;
}

.nav-links li {
    margin: 0 15px;
}

/* Links styling */
.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 16px;
    padding: 10px 15px;
    transition: background-color 0.3s ease, color 0.3s ease;
}

/* Link hover effect */
.nav-links a:hover {
    background-color: #555;
    color: #fff;
    border-radius: 5px;
}

/* Remove dropdown styling */
/* .dropdown {
    display: none; 
}

.dropdown-content {
    display: none; 
}

.dropdown-content a {
    display: none; 
} */

/* Log Out button */
.logout-button {
    background-color: #e74c3c;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.logout-button:hover {
    background-color: #c0392b;
}
</style>
