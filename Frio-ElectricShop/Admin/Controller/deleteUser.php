<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST["id"]);

    if ($id <= 0) {

        $_SESSION["user_message"] = "Invalid customer ID.";

        header("Location: ../View/users.php");
        exit();
    }

    // Start transaction
    $conn->begin_transaction();

    try {

        // Keep old orders but remove their customer reference
        $updateSql = "UPDATE orders
                      SET customer_id = NULL
                      WHERE customer_id = ?";

        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("i", $id);
        $updateStmt->execute();
        $updateStmt->close();

        // Delete customer account
        $deleteSql = "DELETE FROM users
                      WHERE id = ? AND role = 'customer'";

        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("i", $id);
        $deleteStmt->execute();

        if ($deleteStmt->affected_rows > 0) {

            $conn->commit();

            $_SESSION["user_message"] =
                "Customer deleted successfully. Previous orders have been preserved.";

        } else {

            $conn->rollback();

            $_SESSION["user_message"] =
                "Customer could not be deleted.";

        }

        $deleteStmt->close();

    } catch (Exception $e) {

        $conn->rollback();

        $_SESSION["user_message"] =
            "Error deleting customer. Please try again.";

    }

    $conn->close();

    header("Location: ../View/users.php");
    exit();

} else {

    header("Location: ../View/users.php");
    exit();
}

?>
