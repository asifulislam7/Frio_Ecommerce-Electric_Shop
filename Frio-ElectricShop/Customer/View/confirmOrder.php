<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["customer_id"])) {
    header("Location: ../View/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_SESSION["cart"]) || empty($_SESSION["cart"])) {
        header("Location: ../View/cart.php");
        exit();
    }

    $customerId = $_SESSION["customer_id"];
    $location = $_POST["location"];
    $status = "Processing";

    $conn->begin_transaction();

    try {

        // Get customer name and email
        $customerSql = "SELECT name, email FROM users WHERE id = ?";

        $customerStmt = $conn->prepare($customerSql);
        $customerStmt->bind_param("i", $customerId);
        $customerStmt->execute();

        $customerResult = $customerStmt->get_result();
        $customer = $customerResult->fetch_assoc();

        $customerStmt->close();

        if (!$customer) {
            throw new Exception("Customer information not found.");
        }

        $customerName = $customer["name"];
        $customerEmail = $customer["email"];

        // Insert order details with customer information
        $sql = "INSERT INTO orders
                (customer_id, customer_name, customer_email, location, status)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "issss",
            $customerId,
            $customerName,
            $customerEmail,
            $location,
            $status
        );

        $stmt->execute();

        $newOrderID = $conn->insert_id;

        $stmt->close();

        // Insert order products
        $sqlItem = "INSERT INTO order_items
                    (order_id, product_name, quantity, price)
                    VALUES (?, ?, ?, ?)";

        $stmtItem = $conn->prepare($sqlItem);

        foreach ($_SESSION["cart"] as $item) {

            $pName = $item["name"];
            $pQty = $item["qty"];
            $pPrice = $item["price"];

            $stmtItem->bind_param(
                "isid",
                $newOrderID,
                $pName,
                $pQty,
                $pPrice
            );

            $stmtItem->execute();
        }

        $stmtItem->close();

        // Complete transaction
        $conn->commit();

        // Clear cart
        unset($_SESSION["cart"]);

        // Store success message
        $_SESSION["order_success"] =
            "Your order #" . $newOrderID . " has been placed successfully!";

        $conn->close();

        header("Location: ../View/dashboard.php");
        exit();

    } catch (Exception $e) {

        $conn->rollback();

        echo "Order failed: " . htmlspecialchars($e->getMessage());

    }

    $conn->close();

} else {

    header("Location: ../View/checkout.php");
    exit();

}

?>
