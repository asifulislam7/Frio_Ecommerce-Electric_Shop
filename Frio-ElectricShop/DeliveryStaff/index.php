<?php

session_start();

if (isset($_SESSION["delivery_id"])) {
    header("Location: View/orders.php");
    exit();
}

$error = "";

if (isset($_SESSION["delivery_error"])) {
    $error = $_SESSION["delivery_error"];
    unset($_SESSION["delivery_error"]);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>ElectroShop - Delivery Staff Login</title>
    <link rel="stylesheet" href="css/delivery.css">
</head>

<body>

<nav>
    <h2>ElectroShop | Delivery Staff</h2>
</nav>

<div class="login-container">

    <h2>Delivery Staff Login</h2>
    <p>Login to manage your deliveries.</p>

    <?php if ($error != "") { ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form action="Controller/loginValidation.php" method="POST">

        <label>Email Address:</label>
        <input type="email" name="email"
               placeholder="Enter your email" required>

        <label>Password:</label>
        <input type="password" name="password"
               placeholder="Enter your password" required>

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
