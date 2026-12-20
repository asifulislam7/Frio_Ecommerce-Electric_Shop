<?php

session_start();

require_once "../Model/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email == "" || $password == "") {

        $_SESSION["admin_error"] = "Please fill in all fields.";

        header("Location: ../index.php");
        exit();
    }

    $sql = "SELECT * FROM users WHERE email = ? AND role = 'admin'";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        $passwordMatch = password_verify($password, $user["password"])
                         || $password === $user["password"];

        if ($passwordMatch) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $user["id"];

            header("Location: ../View/adminDashboard.php");
            exit();

        } else {

            $_SESSION["admin_error"] = "Incorrect password.";

            header("Location: ../index.php");
            exit();
        }

    } else {

        $_SESSION["admin_error"] = "Admin account not found.";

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
