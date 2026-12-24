<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["delivery_id"])) {

    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $orderId = intval($_POST["order_id"]);
    $status = $_POST["status"];

    // Allowed order statuses
    $allowedStatus = [
        "Processing",
        "Out for Delivery",
        "Delivered",
        "Cancelled"
    ];

    if ($orderId <= 0 || !in_array($status, $allowedStatus)) {

        $_SESSION["delivery_message"] = "Invalid order information.";

        header("Location: ../View/orders.php");
        exit();
    }

    // Update order status
    $sql = "UPDATE orders SET status = ? WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("si", $status, $orderId);

    if ($stmt->execute() && $stmt->affected_rows >= 0) {

        $_SESSION["delivery_message"] =
            "Order status updated successfully.";

    } else {

        $_SESSION["delivery_message"] =
            "Failed to update order status.";

    }

    $stmt->close();
    $conn->close();

    header("Location: ../View/orders.php");
    exit();

} else {

    header("Location: ../View/orders.php");
    exit();
}

?>
