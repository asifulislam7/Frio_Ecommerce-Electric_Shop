<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

$customerName = $_SESSION["customer_name"] ?? "Customer";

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
    <title>Electronic Accessories</title>
    <link rel="stylesheet" href="css/accessoryProducts.css">
</head>

<body>

    <div id="cart-popup">Accessory added to cart!</div>

    <div class="searchbar">

        <div class="user-info">
            <a href="dashboard.php" class="home-link">← Home</a>

            Welcome, <b><?php echo htmlspecialchars($customerName); ?></b>

            <a href="../Controller/logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="cart-section">
            <a href="cart.php" class="view-cart-link">
                View Cart (<span id="cart-count"><?php echo $cartCount; ?></span>)
            </a>
        </div>

    </div>

    <h2 class="page-title">Electronic Accessories</h2>

    <div class="product-container">

        <!-- Product 1 -->
        <div class="product-box">
            <img src="images/accessory1.jpg" class="product-img" alt="Wireless Mouse">
            <div class="product-name">Logitech Wireless Mouse</div>
            <div class="price">৳1,200</div>
            <button class="add-btn"
                onclick="addToCart('Logitech Wireless Mouse', 1200, 'images/accessory1.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 2 -->
        <div class="product-box">
            <img src="images/accessory2.jpg" class="product-img" alt="Keyboard">
            <div class="product-name">Mechanical Keyboard</div>
            <div class="price">৳3,500</div>
            <button class="add-btn"
                onclick="addToCart('Mechanical Keyboard', 3500, 'images/accessory2.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 3 -->
        <div class="product-box">
            <img src="images/accessory3.jpg" class="product-img" alt="Power Bank">
            <div class="product-name">Anker Power Bank</div>
            <div class="price">৳2,800</div>
            <button class="add-btn"
                onclick="addToCart('Anker Power Bank', 2800, 'images/accessory3.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 4 -->
        <div class="product-box">
            <img src="images/accessory4.jpg" class="product-img" alt="USB Hub">
            <div class="product-name">USB-C Hub Adapter</div>
            <div class="price">৳1,800</div>
            <button class="add-btn"
                onclick="addToCart('USB-C Hub Adapter', 1800, 'images/accessory4.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 5 -->
        <div class="product-box">
            <img src="images/accessory5.jpg" class="product-img" alt="Laptop Stand">
            <div class="product-name">Adjustable Laptop Stand</div>
            <div class="price">৳1,500</div>
            <button class="add-btn"
                onclick="addToCart('Adjustable Laptop Stand', 1500, 'images/accessory5.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 6 -->
        <div class="product-box">
            <img src="images/accessory6.jpg" class="product-img" alt="Bluetooth Speaker">
            <div class="product-name">JBL Bluetooth Speaker</div>
            <div class="price">৳4,000</div>
            <button class="add-btn"
                onclick="addToCart('JBL Bluetooth Speaker', 4000, 'images/accessory6.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 7 -->
        <div class="product-box">
            <img src="images/accessory7.jpg" class="product-img" alt="USB Flash Drive">
            <div class="product-name">SanDisk USB Flash Drive</div>
            <div class="price">৳900</div>
            <button class="add-btn"
                onclick="addToCart('SanDisk USB Flash Drive', 900, 'images/accessory7.jpg')">
                Add to Cart
            </button>
        </div>

    </div>

    <div class="footer_style">
        <footer>&copy; 2026 ElectroShop. All Rights Reserved.</footer>
    </div>

    <script src="../Controller/js/mobileProducts.js"></script>

</body>
</html>
