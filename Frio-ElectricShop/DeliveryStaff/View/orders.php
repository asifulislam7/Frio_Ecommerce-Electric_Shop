<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["delivery_id"])) {
    header("Location: ../index.php");
    exit();
}

$message = "";

if (isset($_SESSION["delivery_message"])) {
    $message = $_SESSION["delivery_message"];
    unset($_SESSION["delivery_message"]);
}

// Get all orders with saved customer details
$sql = "SELECT id, customer_id, customer_name, customer_email,
               order_date, location, status
        FROM orders
        ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Delivery Orders - ElectroShop</title>

    <link rel="stylesheet" href="../css/delivery.css">

</head>

<body>

<nav>

    <h2>ElectroShop Delivery</h2>

    <div class="nav-right">

        <span>
            Welcome, <?php echo htmlspecialchars($_SESSION["delivery_name"]); ?>
        </span>

        <a href="../Controller/logout.php">Logout</a>

    </div>

</nav>


<div class="container">

    <div class="page-heading">

        <h1>Manage Orders</h1>

        <p>View all customer orders and update their status.</p>

    </div>


    <?php if ($message != "") { ?>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>


    <div class="orders-container">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($order = $result->fetch_assoc()) { ?>

                <div class="order-card">

                    <!-- Order Header -->

                    <div class="order-header">

                        <h2>
                            Order #<?php echo $order["id"]; ?>
                        </h2>

                        <span class="status-badge">
                            <?php echo htmlspecialchars($order["status"]); ?>
                        </span>

                    </div>


                    <!-- Customer Details -->

                    <div class="order-details">

                        <div class="detail-box">

                            <strong>Customer Name</strong>

                            <span>
                                <?php
                                echo htmlspecialchars(
                                    $order["customer_name"] ?? "Unknown"
                                );
                                ?>
                            </span>

                        </div>

                        <div class="detail-box">

                            <strong>Customer Email</strong>

                            <span>
                                <?php
                                echo htmlspecialchars(
                                    $order["customer_email"] ?? "N/A"
                                );
                                ?>
                            </span>

                        </div>

                        <div class="detail-box">

                            <strong>Delivery Location</strong>

                            <span>
                                <?php echo htmlspecialchars($order["location"]); ?>
                            </span>

                        </div>

                        <div class="detail-box">

                            <strong>Order Date</strong>

                            <span>
                                <?php echo htmlspecialchars($order["order_date"]); ?>
                            </span>

                        </div>

                    </div>


                    <!-- Ordered Products -->

                    <div class="products-section">

                        <h3>Ordered Products</h3>

                        <ul class="product-list">

                            <?php

                            $itemSql = "SELECT product_name, quantity, price
                                        FROM order_items
                                        WHERE order_id = ?";

                            $itemStmt = $conn->prepare($itemSql);

                            $itemStmt->bind_param("i", $order["id"]);

                            $itemStmt->execute();

                            $itemResult = $itemStmt->get_result();

                            if ($itemResult->num_rows > 0) {

                                while ($item = $itemResult->fetch_assoc()) {

                            ?>

                                    <li>

                                        <span>
                                            <?php echo htmlspecialchars($item["product_name"]); ?>
                                        </span>

                                        <span class="quantity">
                                            Qty: <?php echo $item["quantity"]; ?>
                                            | ৳<?php echo number_format($item["price"], 2); ?>
                                        </span>

                                    </li>

                            <?php

                                }

                            } else {

                            ?>

                                <li>No products found.</li>

                            <?php

                            }

                            $itemStmt->close();

                            ?>

                        </ul>

                    </div>


                    <!-- Update Order Status -->

                    <div class="delivery-action">

                        <form action="../Controller/updateOrderStatus.php"
                              method="POST"
                              class="status-form">

                            <input type="hidden"
                                   name="order_id"
                                   value="<?php echo $order["id"]; ?>">

                            <label>Update Order Status:</label>

                            <select name="status" required>

                                <option value="Processing"
                                    <?php if ($order["status"] == "Processing") echo "selected"; ?>>
                                    Processing
                                </option>

                                <option value="Out for Delivery"
                                    <?php if ($order["status"] == "Out for Delivery") echo "selected"; ?>>
                                    Out for Delivery
                                </option>

                                <option value="Delivered"
                                    <?php if ($order["status"] == "Delivered") echo "selected"; ?>>
                                    Delivered
                                </option>

                                <option value="Cancelled"
                                    <?php if ($order["status"] == "Cancelled") echo "selected"; ?>>
                                    Cancelled
                                </option>

                            </select>

                            <button type="submit">
                                Update Status
                            </button>

                        </form>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="empty-message">
                No orders found.
            </div>

        <?php } ?>

    </div>

</div>


<footer>

    <p>&copy; 2026 ElectroShop. All Rights Reserved.</p>

</footer>

</body>
</html>
