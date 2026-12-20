
<?php

session_start();

if (isset($_SESSION["admin_id"])) {
    header("Location: View/adminDashboard.php");
    exit();
}

$error = "";

if (isset($_SESSION["admin_error"])) {
    $error = $_SESSION["admin_error"];
    unset($_SESSION["admin_error"]);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>ElectroShop - Admin Login</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <nav>
        <h2>ElectroShop | Admin</h2>
    </nav>

    <div class="container">

        <h2>Admin Login</h2>

        <?php if ($error != "") { ?>
            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php } ?>

        <form action="Controller/loginValidation.php" method="POST">

            <label>Email Address:</label>
            <input type="email" name="email"
                   placeholder="Enter admin email" required>

            <label>Password:</label>
            <input type="password" name="password"
                   placeholder="Enter admin password" required>

            <button type="submit">Login</button>

        </form>

        <a href="../index.php" class="back-link">
            ← Back to Home
        </a>

    </div>

    <footer>
        <p>&copy; 2026 ElectroShop. All Rights Reserved.</p>
    </footer>

</body>
</html>
