<?php

require_once "../Model/config.php";

$q = "";

if (isset($_GET["q"])) {
    $q = trim($_GET["q"]);
}

$search = "%" . $q . "%";

$sql = "SELECT category FROM products
        WHERE product_name LIKE ?
        LIMIT 1";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $search);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $row = $result->fetch_assoc();

    $category = $row["category"];

    if ($category == "Mobile Phones") {
        header("Location: ../View/mobileProducts.php");
    }
    else if ($category == "Laptops") {
        header("Location: ../View/laptopProducts.php");
    }
    else if ($category == "Headphones") {
        header("Location: ../View/headphoneProducts.php");
    }
    else if ($category == "Electronic Accessories") {
        header("Location: ../View/accessoryProducts.php");
    }
    else {
        header("Location: ../View/dashboard.php");
    }

} else {

    echo "<script>
        alert('Product not found!');
        window.location.href='../View/dashboard.php';
    </script>";

}

$stmt->close();
$conn->close();

?>
