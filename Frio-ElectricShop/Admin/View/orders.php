<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit();
}

$message = "";

if (isset($_SESSION["order_message"])) {
    $message = $_SESSION["order_message"];
    unset($_SESSION["order_message"]);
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

    <title>Manage Orders - ElectroShop</title>

    <link rel="stylesheet" href="../css/dashboard.css">

    <style>

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: #172554;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #64748b;
        }

        .orders-container {
            display: flex;
            flex-direction: column;
            gap: 22px;
            margin-top: 25px;
        }

        .order-card {
            background: #ffffff;
            border: 1px solid #dbe3ef;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .order-header h2 {
            color: #172554;
            font-size: 20px;
            margin: 0;
        }

        .order-date {
            color: #64748b;
            font-size: 14px;
        }

        .order-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 18px 0;
        }

        .detail-box {
            background: #f4f7fb;
            padding: 12px;
            border-radius: 6px;
        }

        .detail-box strong {
            display: block;
            color: #172554;
            margin-bottom: 5px;
        }

        .detail-box span {
            color: #475569;
        }

        .products-section {
            margin-top: 20px;
        }

        .products-section h3 {
            color: #172554;
            margin-bottom: 12px;
        }

        .product-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .product-list li {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }

        .product-list li:last-child {
            border-bottom: none;
        }

        .product-quantity {
            color: #64748b;
            white-space: nowrap;
        }

        .status-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
        }

        .status-label {
            color: #172554;
            font-weight: 600;
        }

        .status-badge {
            display: inline-block;
            margin-top: 7px;
            padding: 7px 13px;
            border-radius: 20px;
            background: #e0eafe;
            color: #1e40af;
            font-size: 13px;
        }

        .status-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .status-form select {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            min-width: 175px;
            background: white;
        }

        .status-form button {
            padding: 11px 18px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .status-form button:hover {
            background: #1d4ed8;
        }

        .message {
            padding: 12px 15px;
            background: #e0eafe;
            color: #172554;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .empty-message {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px;
            color: #64748b;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2563eb;
            text-decoration: none;
        }

        @media (max-width: 650px) {

            .order-card {
                padding: 16px;
            }

            .order-details {
                grid-template-columns: 1fr;
            }

            .status-section {
                align-items: flex-start;
                flex-direction: column;
            }

            .status-form {
                width: 100%;
            }

            .status-form select {
                flex: 1;
                min-width: 0;
            }

            .product-list li {
                font-size: 14px;
            }

        }

    </style>

</head>

<body>

<!-- Navbar -->

<nav>

    <h2>ElectroShop Admin</h2>

    <div class="nav-right">

        <a href="adminDashboard.php">Dashboard</a>

        <a href="../Controller/logout.php">Logout</a>

    </div>

</nav>


<!-- Main Content -->

<div class="container">

    <div class="page-heading">

        <h1>Manage Orders</h1>

        <p>View customer orders and update their status.</p>

    </div>


    <?php if ($message != "") { ?>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>


    <!-- Orders List -->

    <div class="orders-container">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($order = $result->fetch_assoc()) { ?>

                <div class="order-card">

                    <!-- Order Header -->

                    <div class="order-header">

                        <h2>
                            Order #<?php echo $order["id"]; ?>
                        </h2>

                        <span class="order-date">
                            <?php echo htmlspecialchars($order["order_date"]); ?>
                        </span>

                    </div>


                    <!-- Customer Details -->

                    <div class="order-details">

                        <div class="detail-box">

                            <strong>Customer</strong>

                            <span>
                                <?php
                                echo htmlspecialchars(
                                    $order["customer_name"] ?? "Unknown"
                                );
                                ?>
                            </span>

                        </div>

                        <div class="detail-box">

                            <strong>Email</strong>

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

                            <strong>Customer ID</strong>

                            <span>
                                <?php
                                echo $order["customer_id"] !== null
                                    ? $order["customer_id"]
                                    : "Account Deleted";
                                ?>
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

                                        <span class="product-quantity">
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


                    <!-- Status and Update -->

                    <div class="status-section">

                        <div>

                            <span class="status-label">Current Status</span>

                            <br>

                            <span class="status-badge">
                                <?php echo htmlspecialchars($order["status"]); ?>
                            </span>

                        </div>


                        <form action="../Controller/updateOrderStatus.php"
                              method="POST"
                              class="status-form">

                            <input type="hidden"
                                   name="order_id"
                                   value="<?php echo $order["id"]; ?>">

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


    <a href="adminDashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>


<!-- Footer -->

<footer>

    <p>&copy; 2026 ElectroShop. All Rights Reserved.</p>

</footer>

</body>
</html>
