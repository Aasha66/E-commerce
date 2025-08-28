
<!-- last added -->
<header class="header">
   <div class="flex">

      <!-- Search form replacing logo and aligning to the left -->
      <div class="search-section">
         <form action="items.php" method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Search for products..." required>
            <button type="submit" class="search-btn">Search</button>
         </form>

         <!-- Category buttons -->
         <div class="category-buttons">
            <a href="items.php?category=all" class="category-btn">All</a>
            <a href="items.php?category=women" class="category-btn">Women</a>
            <a href="items.php?category=men" class="category-btn">Men</a>
            <a href="items.php?category=child" class="category-btn">Child</a>
         </div>
      </div>

      <div class="nav-section">
         <nav class="navbar">
            <a href="items.php">view products</a>
         </nav>

         <!-- Display total number of cart items -->
         <a href="cart.php" class="cart">cart <span>(<?php echo $total_items; ?>)</span></a>
         


         <div id="menu-btn" class="fas fa-bars"></div>
      </div>

   </div>
</header>





























<!-- Add some CSS for styling the layout, navbar, and hover effects -->
<style>
   /* General styling */
   .header {
      background-color: #f8f8f8;
      padding: 10px 20px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
   }

   .flex {
      display: flex;
      justify-content: space-between;
      align-items: center;
   }

   /* Search section styling */
   .search-section {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
   }

   .search-bar {
      display: flex;
      flex-direction: row;
      align-items: center;
   }

   .search-bar input {
      width: 300px;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      transition: border-color 0.3s ease;
   }

   .search-bar input:hover {
      border-color: #333;
   }

   .search-bar .search-btn {
      padding: 10px 20px;
      border: none;
      background-color: #28a745; /* Green background for search button */
      color: white;
      border-radius: 5px;
      cursor: pointer;
      margin-left: 10px;
      transition: background-color 0.3s ease;
      font-weight: bold;
   }

   .search-bar .search-btn:hover {
      background-color: #218838; /* Darker green on hover for search button */
   }

   /* Category buttons styling */
   .category-buttons {
      display: flex;
      gap: 10px;
      margin-top: 10px;
   }

   .category-btn {
      padding: 10px 15px;
      background-color: #28a745; /* Green background for category buttons */
      border-radius: 5px;
      text-decoration: none;
      color: white;
      font-weight: bold; /* Bold text */
      transition: background-color 0.3s ease, color 0.3s ease;
   }

   .category-btn:hover {
      background-color: #218838; /* Darker green on hover for category buttons */
   }

   /* Navbar and right-side section styling */
   .nav-section {
      display: flex;
      align-items: center;
   }

   .navbar {
      display: flex;
      gap: 15px;
      background-color: #007BFF; /* Set navbar background to blue */
      padding: 10px;
      border-radius: 5px;
   }

   .navbar a {
      text-decoration: none;
      color: white; /* White text color on the navbar */
      padding: 8px 12px;
      border-radius: 5px;
      transition: background-color 0.3s ease, color 0.3s ease;
   }

   .navbar a:hover {
      background-color: #0056b3; /* Darker blue on hover */
      color: white;
   }

   /* Cart styling */
   .cart {
      background-color: #007BFF; /* Blue background for the cart */
      color: white; /* White text for the cart */
      padding: 10px 15px;
      border-radius: 5px;
      text-decoration: none;
      transition: background-color 0.3s ease, color 0.3s ease;
   }

   .cart:hover {
      background-color: #0056b3; /* Darker blue on hover for the cart */
   }

   .cart span {
      background-color: #f00;
      color: #fff;
      border-radius: 50%;
      padding: 2px 6px;
      margin-left: 5px;
   }

   /* Menu button styling */
   #menu-btn {
      font-size: 24px;
      cursor: pointer;
      color: #333;
      margin-left: 20px;
      transition: color 0.3s ease;
   }

   #menu-btn:hover {
      color: #555;
   }
</style>
