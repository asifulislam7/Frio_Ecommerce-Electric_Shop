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
    <title>Laptops</title>
    <link rel="stylesheet" href="css/laptopProducts.css">
</head>

<body>

    <div id="cart-popup">Laptop added to cart!</div>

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

    <h2 class="page-title">Laptops</h2>

    <div class="product-container">

        <!-- Product 1 -->
        <div class="product-box">
            <img src="images/laptop1.jpg" class="product-img" alt="HP Laptop">
            <div class="product-name">HP Pavilion 15</div>
            <div class="price">৳75,000</div>
            <button class="add-btn"
                onclick="addToCart('HP Pavilion 15', 75000, 'images/laptop1.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 2 -->
        <div class="product-box">
            <img src="images/laptop2.jpg" class="product-img" alt="Dell Laptop">
            <div class="product-name">Dell Inspiron 15</div>
            <div class="price">৳68,000</div>
            <button class="add-btn"
                onclick="addToCart('Dell Inspiron 15', 68000, 'images/laptop2.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 3 -->
        <div class="product-box">
            <img src="images/laptop3.jpg" class="product-img" alt="Asus Laptop">
            <div class="product-name">ASUS VivoBook 15</div>
            <div class="price">৳62,000</div>
            <button class="add-btn"
                onclick="addToCart('ASUS VivoBook 15', 62000, 'images/laptop3.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 4 -->
        <div class="product-box">
            <img src="images/laptop4.jpg" class="product-img" alt="Lenovo Laptop">
            <div class="product-name">Lenovo IdeaPad Slim 3</div>
            <div class="price">৳58,000</div>
            <button class="add-btn"
                onclick="addToCart('Lenovo IdeaPad Slim 3', 58000, 'images/laptop4.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 5 -->
        <div class="product-box">
            <img src="images/laptop5.jpg" class="product-img" alt="Apple MacBook">
            <div class="product-name">Apple MacBook Air M2</div>
            <div class="price">৳1,15,000</div>
            <button class="add-btn"
                onclick="addToCart('Apple MacBook Air M2', 115000, 'images/laptop5.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 6 -->
        <div class="product-box">
            <img src="images/laptop6.jpg" class="product-img" alt="Acer Laptop">
            <div class="product-name">Acer Aspire 5</div>
            <div class="price">৳65,000</div>
            <button class="add-btn"
                onclick="addToCart('Acer Aspire 5', 65000, 'images/laptop6.jpg')">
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
