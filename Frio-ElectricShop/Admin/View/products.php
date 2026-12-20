<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit();
}

// Get all products
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Manage Products - ElectroShop</title>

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

        .table-container {
            width: 100%;
            overflow-x: auto;
            background: white;
            border-radius: 10px;
            border: 1px solid #dbe3ef;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #172554;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        tr:hover td {
            background: #f1f5fb;
        }

        .product-image {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 4px;
        }

        .no-image {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            color: #64748b;
            border-radius: 6px;
            font-size: 12px;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2563eb;
            text-decoration: none;
        }

    </style>

</head>

<body>

<nav>

    <h2>ElectroShop Admin</h2>

    <div class="nav-right">

        <a href="adminDashboard.php">Dashboard</a>

        <a href="../Controller/logout.php">Logout</a>

    </div>

</nav>


<div class="container">

    <div class="page-heading">

        <h1>Manage Products</h1>

        <p>View all products available in ElectroShop.</p>

    </div>


    <div class="table-container">

        <table>

            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price (৳)</th>
                <th>Product Image</th>
            </tr>


            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($product = $result->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo $product["id"]; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($product["product_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($product["category"]); ?>
                        </td>

                        <td>
                            ৳<?php echo number_format($product["price"], 2); ?>
                        </td>

                        <td>

                            <?php

                            $imagePath = $product["image_path"];

                            // Check possible image locations
                            $imageLocations = [
                                [
                                    "file" => __DIR__ . "/../../" . $imagePath,
                                    "url" => "../../" . $imagePath
                                ],
                                [
                                    "file" => __DIR__ . "/../../Customer/View/" . $imagePath,
                                    "url" => "../../Customer/View/" . $imagePath
                                ]
                            ];

                            $imageFound = false;

                            foreach ($imageLocations as $location) {

                                if (
                                    !empty($imagePath) &&
                                    file_exists($location["file"])
                                ) {

                                    $imageUrl = $location["url"];
                                    $imageFound = true;
                                    break;

                                }

                            }

                            ?>

                            <?php if ($imageFound) { ?>

                                <img
                                    src="<?php echo htmlspecialchars($imageUrl); ?>"
                                    alt="<?php echo htmlspecialchars($product["product_name"]); ?>"
                                    class="product-image"
                                >

                            <?php } else { ?>

                                <div class="no-image">
                                    No Image
                                </div>

                            <?php } ?>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5" style="text-align:center;">
                        No products found.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>


    <a href="adminDashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>


<footer>

    <p>&copy; 2026 ElectroShop. All Rights Reserved.</p>

</footer>

</body>
</html>
