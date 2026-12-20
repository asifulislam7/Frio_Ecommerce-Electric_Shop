<?php

session_start();

require_once "../Model/config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $gender = $_POST["gender"];
    $country = trim($_POST["country"]);
    $role = $_POST["role"];

    // Check empty fields

    if ($name == "" || $email == "" || $password == ""
        || $gender == "" || $country == "" || $role == "") {

        $_SESSION["user_message"] = "Please fill in all fields.";

        header("Location: ../View/users.php");
        exit();
    }

    // Validate role

    if (!in_array($role, ["customer", "delivery"])) {

        $_SESSION["user_message"] = "Invalid role.";

        header("Location: ../View/users.php");
        exit();
    }

    // Check duplicate email

    $checkSql = "SELECT id FROM users WHERE email = ?";

    $checkStmt = $conn->prepare($checkSql);

    $checkStmt->bind_param("s", $email);

    $checkStmt->execute();

    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {

        $_SESSION["user_message"] = "Email already exists.";

    } else {

        // Hash password

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user

        $sql = "INSERT INTO users
                (name, email, password, gender, country, role)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $name,
            $email,
            $hashedPassword,
            $gender,
            $country,
            $role
        );

        if ($stmt->execute()) {

            $_SESSION["user_message"] = "User added successfully.";

        } else {

            $_SESSION["user_message"] = "Failed to add user.";

        }

        $stmt->close();

    }

    $checkStmt->close();
    $conn->close();

    header("Location: ../View/users.php");
    exit();

} else {

    header("Location: ../View/users.php");
    exit();
}

?>
