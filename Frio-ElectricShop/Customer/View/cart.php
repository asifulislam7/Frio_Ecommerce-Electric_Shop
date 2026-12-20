<?php

session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

$cartItems = $_SESSION["cart"] ?? [];
$grandTotal = 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart</title>

    <link rel="stylesheet" href="css/cart.css">
</head>

<body>

    <div class="cart-container">

        <h2>Shopping Cart</h2>

        <table>

            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>

            <?php if (empty($cartItems)): ?>

                <tr>
                    <td colspan="6">
                        Your cart is empty!
                        <br><br>
                        <a href="dashboard.php" class="shop-link">
                            Go back to shop
                        </a>
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($cartItems as $name => $item):

                    $qty = $item["qty"] ?? 1;
                    $subtotal = $item["price"] * $qty;

                    $grandTotal += $subtotal;

                ?>

                    <tr>

                        <td>
                            <img src="<?php echo htmlspecialchars($item["image"]); ?>"
                                 width="60" alt="Product">
                        </td>

                        <td>
                            <?php echo htmlspecialchars($item["name"]); ?>
                        </td>

                        <td>
                            ৳<?php echo number_format($item["price"]); ?>
                        </td>

                        <td>

                            <a href="../Controller/cartController.php?remove=<?php echo urlencode($name); ?>"
                               class="qty-btn">-</a>

                            <span class="quantity">
                                <?php echo $qty; ?>
                            </span>

                            <a href="../Controller/cartController.php?add_one=<?php echo urlencode($name); ?>"
                               class="qty-btn">+</a>

                        </td>

                        <td>
                            ৳<?php echo number_format($subtotal); ?>
                        </td>

                        <td>
                            <a href="../Controller/cartController.php?delete_full=<?php echo urlencode($name); ?>"
                               class="remove-link">
                                Delete All
                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </table>

        <?php if (!empty($cartItems)): ?>

            <div class="total">
                Grand Total: ৳<?php echo number_format($grandTotal); ?>
            </div>

            <div class="cart-buttons">

                <a href="dashboard.php" class="btn-main continue-btn">
                    ← Continue Shopping
                </a>

                <a href="../Controller/cartController.php?clear=1"
                   class="btn-main clear-btn">
                    Clear Cart
                </a>

                <a href="checkout.php" class="btn-main checkout-btn">
                    Place Order
                </a>

            </div>

        <?php endif; ?>

    </div>

</body>
</html>
