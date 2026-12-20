<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $orderId = intval($_POST["order_id"]);
    $status = $_POST["status"];

    $allowedStatus = [
        "Processing",
        "Out for Delivery",
        "Delivered",
        "Cancelled"
    ];

    if (!in_array($status, $allowedStatus)) {

        $_SESSION["order_message"] = "Invalid order status.";

    } else {

        $sql = "UPDATE orders SET status = ? WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $status, $orderId);

        if ($stmt->execute() && $stmt->affected_rows >= 0) {
            $_SESSION["order_message"] = "Order status updated successfully.";
        } else {
            $_SESSION["order_message"] = "Failed to update order status.";
        }

        $stmt->close();
    }

    $conn->close();

    header("Location: ../View/orders.php");
    exit();

} else {

    header("Location: ../View/orders.php");
    exit();
}

?>
