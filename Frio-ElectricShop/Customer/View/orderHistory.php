<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

$customerId = $_SESSION["customer_id"];
$customerName = $_SESSION["customer_name"];

$sql = "SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customerId);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Order History</title>

    <link rel="stylesheet" href="css/orderHistory.css">
</head>

<body>

    <div class="history-container">

        <h2>
            Welcome <?php echo htmlspecialchars($customerName); ?>,
            Your Orders
        </h2>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Order Date</th>
                <th>Location</th>
                <th>Status</th>
            </tr>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td>#<?php echo $row["id"]; ?></td>

                        <td><?php echo htmlspecialchars($row["order_date"]); ?></td>

                        <td><?php echo htmlspecialchars($row["location"]); ?></td>

                        <td class="status-<?php echo strtolower(str_replace(' ', '', $row["status"])); ?>">
                            <?php echo htmlspecialchars($row["status"]); ?>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4">No orders found.</td>
                </tr>

            <?php endif; ?>

        </table>

        <br>

        <a href="dashboard.php" class="back-btn">
            Back to Dashboard
        </a>

    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
