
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
    <title>Mobile Phones</title>
    <link rel="stylesheet" href="css/mobileProducts.css">
</head>

<body>

    <div id="cart-popup">Mobile added to cart!</div>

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

    <h2 class="page-title">Mobile Phones</h2>

    <div class="product-container">

        <!-- Product 1 -->
        <div class="product-box">
            <img src="images/mobile1.jpg" class="product-img" alt="iPhone">
            <div class="product-name">Apple iPhone 15</div>
            <div class="price">৳85,000</div>
            <button class="add-btn"
                onclick="addToCart('Apple iPhone 15', 85000, 'images/mobile1.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 2 -->
        <div class="product-box">
            <img src="images/mobile2.jpg" class="product-img" alt="Samsung">
            <div class="product-name">Samsung Galaxy S24</div>
            <div class="price">৳75,000</div>
            <button class="add-btn"
                onclick="addToCart('Samsung Galaxy S24', 75000, 'images/mobile2.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 3 -->
        <div class="product-box">
            <img src="images/mobile3.jpg" class="product-img" alt="Redmi">
            <div class="product-name">Xiaomi Redmi Note 13</div>
            <div class="price">৳25,000</div>
            <button class="add-btn"
                onclick="addToCart('Xiaomi Redmi Note 13', 25000, 'images/mobile3.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 4 -->
        <div class="product-box">
            <img src="images/mobile4.jpg" class="product-img" alt="Google Pixel">
            <div class="product-name">Google Pixel 8</div>
            <div class="price">৳65,000</div>
            <button class="add-btn"
                onclick="addToCart('Google Pixel 8', 65000, 'images/mobile4.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 5 -->
        <div class="product-box">
            <img src="images/mobile5.jpg" class="product-img" alt="OnePlus">
            <div class="product-name">OnePlus 12</div>
            <div class="price">৳90,000</div>
            <button class="add-btn"
                onclick="addToCart('OnePlus 12', 90000, 'images/mobile5.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 6 -->
        <div class="product-box">
            <img src="images/mobile6.jpg" class="product-img" alt="Vivo">
            <div class="product-name">Vivo V30</div>
            <div class="price">৳45,000</div>
            <button class="add-btn"
                onclick="addToCart('Vivo V30', 45000, 'images/mobile6.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 7 -->
        <div class="product-box">
            <img src="images/mobile7.jpg" class="product-img" alt="Realme">
            <div class="product-name">Realme 12 Pro</div>
            <div class="price">৳35,000</div>
            <button class="add-btn"
                onclick="addToCart('Realme 12 Pro', 35000, 'images/mobile7.jpg')">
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
