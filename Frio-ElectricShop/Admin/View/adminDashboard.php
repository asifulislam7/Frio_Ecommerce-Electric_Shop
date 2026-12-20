<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: index.php");
    exit();
}

$adminId = $_SESSION["admin_id"];

$sql = "SELECT * FROM users WHERE id = ? AND role = 'admin'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $adminId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    session_unset();
    session_destroy();

    header("Location: index.php");
    exit();
}

$admin = $result->fetch_assoc();

// Total products
$productResult = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
);
$productCount = $productResult->fetch_assoc()["total"];

// Total customers
$userResult = $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'"
);
$userCount = $userResult->fetch_assoc()["total"];

// Total orders
$orderResult = $conn->query(
    "SELECT COUNT(*) AS total FROM orders"
);
$orderCount = $orderResult->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html>
<head>
    <title>ElectroShop - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

    <nav>
        <h2>ElectroShop Admin</h2>

        <div class="nav-right">
            <span>
                Welcome,
                <?php echo htmlspecialchars($admin["name"]); ?>
            </span>

            <a href="../Controller/logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">

        <h1>Admin Dashboard</h1>
        <p>Manage your ElectroShop system from here.</p>

        <div class="cards">

            <div class="card">
                <h3>Total Products</h3>
                <h1><?php echo $productCount; ?></h1>
                <a href="products.php">View Products</a>
            </div>

            <div class="card">
                <h3>Total Customers</h3>
                <h1><?php echo $userCount; ?></h1>
                <a href="users.php">Manage Users</a>
            </div>

            <div class="card">
                <h3>Total Orders</h3>
                <h1><?php echo $orderCount; ?></h1>
                <a href="orders.php">Manage Orders</a>
            </div>

        </div>

    </div>

    <footer>
        <p>&copy; 2026 ElectroShop. All Rights Reserved.</p>
    </footer>

</body>
</html>
