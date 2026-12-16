<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

$customerName = $_SESSION["customer_name"];

$cartCount = 0;

if (isset($_SESSION["cart"])) {
    foreach ($_SESSION["cart"] as $item) {
        $cartCount += $item["qty"];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electronic Shop Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

    <div class="searchbar">

        <div class="user-info">
            Welcome, <b><?php echo htmlspecialchars($customerName); ?></b>

            <a href="profile.php" class="profile-link">My Profile</a>

            <a href="../Controller/logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="search-box-container">
            <input type="text"
                   placeholder="Search electronic products..."
                   class="searchbar_input">

            <button type="button" class="search-btn">Search</button>
        </div>

        <div class="cart-header">
            <a href="cart.php" class="view-cart-link">View Cart (<?php echo $cartCount; ?>) </a>
        </div>

    </div>

    <div class="welcome">

        <div class="welcome-content">
            <h1>Welcome to ElectroShop!</h1>

            <p>Your One-Stop Shop for Electronic Products</p>

            <p>Discover the latest gadgets and technology at great prices.</p>

            <a href="#products" class="shop-btn">Explore Products</a>
        </div>

    </div>

    <h2 class="section-title" id="products">Shop by Category</h2>

    <div class="product-container">

        <div class="product-box">
            <img src="images/laptop.jpg"
                 alt="Laptop"
                 class="product-img">

            <h3>Laptops</h3>

            <a href="laptopProducts.php">
                <button type="button"><b>View Laptops</b></button>
            </a>
        </div>

        <div class="product-box">
            <img src="images/mobile.jpg"
                 alt="Mobile Phone"
                 class="product-img">

            <h3>Mobile Phones</h3>

            <a href="mobileProducts.php">
                <button type="button"><b>View Mobiles</b></button>
            </a>
        </div>

        <div class="product-box">
            <img src="images/headphones.jpg"
                 alt="Headphones"
                 class="product-img">

            <h3>Headphones</h3>

            <a href="headphoneProducts.php">
                <button type="button"><b>View Headphones</b></button>
            </a>
        </div>

        <div class="product-box">
            <img src="images/accessories.jpg"
                 alt="Electronic Accessories"
                 class="product-img">

            <h3>Electronic Accessories</h3>

            <a href="accessoryProducts.php">
                <button type="button"><b>View Accessories</b></button>
            </a>
        </div>

        <div class="product-box">
            <img src="images/order.jpg"
                 alt="Order History"
                 class="product-img">

            <h3>My Orders</h3>

            <a href="orderHistory.php">
                <button type="button"><b>Order History</b></button>
            </a>
        </div>

    </div>

    <div class="footer_style">
        <hr>

        <footer>
            &copy; 2026 ElectroShop. All Rights Reserved.
        </footer>
    </div>

    <script src="../Controller/js/dashboard.js"></script>

</body>
</html>
