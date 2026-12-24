<?php

session_start();

require_once "../Model/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email == "" || $password == "") {

        $_SESSION["delivery_error"] = "Please fill in all fields.";

        header("Location: ../index.php");
        exit();
    }

    // Check delivery staff account
    $sql = "SELECT * FROM users
            WHERE email = ? AND role = 'delivery'";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Check hashed or existing plain-text password
        $passwordMatch =
            password_verify($password, $user["password"]) ||
            $password === $user["password"];

        if ($passwordMatch) {

            session_regenerate_id(true);

            $_SESSION["delivery_id"] = $user["id"];
            $_SESSION["delivery_name"] = $user["name"];

            header("Location: ../View/orders.php");
            exit();

        } else {

            $_SESSION["delivery_error"] = "Incorrect password.";

            header("Location: ../index.php");
            exit();
        }

    } else {

        $_SESSION["delivery_error"] =
            "Delivery Staff account not found.";

        header("Location: ../index.php");
        exit();
    }

    $stmt->close();
    $conn->close();

} else {

    header("Location: ../index.php");
    exit();
}

?>
