<?php

session_start();

require_once "../Model/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $country = $_POST["country"] ?? "";
    $terms = $_POST["terms"] ?? "";

    // Validation
    if ($name == "" || $email == "" || $password == "" ||
        $confirm == "" || $gender == "" || $country == "" || $terms == "") {

        die("All fields are required.");

    }

    if (!preg_match("/^[A-Za-z ]{3,}$/", $name)) {
        die("Invalid name.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address.");
    }

    if (strlen($password) < 6) {
        die("Password must be at least 6 characters.");
    }

    if ($password !== $confirm) {
        die("Passwords do not match.");
    }

    if (!in_array($gender, ["male", "female", "other"], true)) {
        die("Invalid gender.");
    }

    if (!in_array($country, ["bangladesh", "india", "usa", "uk", "other"], true)) {
        die("Invalid country.");
    }

    // Check existing email
    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        die("Email already registered.");
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert customer
    $sql = "INSERT INTO users (name, email, password, gender, country, role)
            VALUES (?, ?, ?, ?, ?, 'customer')";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $name,
        $email,
        $hashedPassword,
        $gender,
        $country
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../View/login.php");
        exit();

    } else {
        echo "Registration failed.";
    }

} else {
    header("Location: ../View/register.php");
    exit();
}

?>
