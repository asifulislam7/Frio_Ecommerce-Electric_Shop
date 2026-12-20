<?php

require_once "../Model/config.php";


$q = $_GET["q"] ?? "";

if ($q !== "") {

    $search = "%" . $q . "%";

    $sql = "SELECT product_name, category, image_path
            FROM products
            WHERE product_name LIKE ?
            LIMIT 5";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $search);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {

            $name = htmlspecialchars($row["product_name"]);
            $cat = htmlspecialchars($row["category"]);
            $img = htmlspecialchars($row["image_path"]);

            echo "<div onclick='selectSuggestion(\"$name\", \"$cat\")'
                  style='display:flex; align-items:center; border-bottom:1px solid #ccc; padding:8px; cursor:pointer; background:white; color:black;'>";

            echo "<img src='$img'
                  style='width:35px; height:35px; object-fit:cover; margin-right:12px; border-radius:3px;'>";

            echo "<span>$name</span>";

            echo "</div>";

        }

    } else {

        echo "<div style='padding:10px; background:white; color:red;'>
                No suggestions found
              </div>";

    }

    $stmt->close();
}

$conn->close();

?>
