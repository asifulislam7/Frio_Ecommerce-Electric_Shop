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
    <title>Headphones</title>
    <link rel="stylesheet" href="css/headphoneProducts.css">
</head>

<body>

    <div id="cart-popup">Headphone added to cart!</div>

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

    <h2 class="page-title">Headphones</h2>

    <div class="product-container">

        <!-- Product 1 -->
        <div class="product-box">
            <img src="images/headphone1.jpg" class="product-img" alt="Sony Headphones">
            <div class="product-name">Sony WH-CH520</div>
            <div class="price">৳5,500</div>
            <button class="add-btn"
                onclick="addToCart('Sony WH-CH520', 5500, 'images/headphone1.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 2 -->
        <div class="product-box">
            <img src="images/headphone2.jpg" class="product-img" alt="JBL Headphones">
            <div class="product-name">JBL Tune 510BT</div>
            <div class="price">৳4,500</div>
            <button class="add-btn"
                onclick="addToCart('JBL Tune 510BT', 4500, 'images/headphone2.jpg')">
                Add to Cart
            </button>
        </div>

        <!-- Product 3 -->
        <div class="product-box">
            <img src="images/headphone3.jpg" class="product-img" alt="Anker Headphones">
            <div class="product-name">Anker Soundcore Q20i</div>
            <div class="price">৳6,000</div>
            <button class="add-btn"
                onclick="addToCart('Anker Soundcore Q20i', 6000, 'images/headphone3.jpg')">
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
