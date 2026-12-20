<?php

session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION["cart"]) || empty($_SESSION["cart"])) {
    header("Location: dashboard.php");
    exit();
}

$customerName = $_SESSION["customer_name"];

$grandTotal = 0;

foreach ($_SESSION["cart"] as $item) {
    $grandTotal += ($item["price"] * $item["qty"]);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout - ElectroShop</title>

    <link rel="stylesheet" href="css/checkout.css">
</head>

<body>

    <div class="checkout-box">

        <h2>Confirm Your Order</h2>

        <p>
            Customer:
            <b><?php echo htmlspecialchars($customerName); ?></b>
        </p>

        <p>
            Total Amount:
            <b>৳<?php echo number_format($grandTotal); ?></b>
        </p>

        <form action="../Controller/confirmOrder.php" method="POST">

            <label>Delivery Location:</label>

            <select name="location" required>

                <option value="">Select Your Location</option>
                <option value="Dhanmondi">Dhanmondi</option>
                <option value="Bashundhara R/A">Bashundhara R/A</option>
                <option value="Uttara">Uttara</option>
                <option value="Kuril">Kuril</option>
                <option value="Mirpur">Mirpur</option>
                <option value="Mohakhali">Mohakhali</option>
                <option value="Banani">Banani</option>
                <option value="Gulshan">Gulshan</option>

            </select>

            <button type="submit" class="confirm-btn">
                Confirm & Place Order
            </button>

        </form>

        <a href="cart.php" class="back-link">← Back to Cart</a>

    </div>

</body>
</html>
