<?php

session_start();

require_once "../Model/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {
        $_SESSION["login_error"] = "All fields are required.";
        $_SESSION["old_email"] = $email;

        header("Location: ../View/login.php");
        exit();
    }

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["password"])) {

            if ($user["role"] == "customer") {

                $_SESSION["customer_id"] = $user["id"];
                $_SESSION["customer_name"] = $user["name"];
                $_SESSION["customer_email"] = $user["email"];

                header("Location: ../View/dashboard.php");
                exit();

            } else {
                $_SESSION["login_error"] = "Customer account not found.";
            }

        } else {
            $_SESSION["login_error"] = "Incorrect email or password.";
        }

    } else {
        $_SESSION["login_error"] = "Incorrect email or password.";
    }

    $_SESSION["old_email"] = $email;

    header("Location: ../View/login.php");
    exit();

} else {
    header("Location: ../View/login.php");
    exit();
}

?>