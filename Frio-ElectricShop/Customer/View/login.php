
<?php
session_start();

if (isset($_SESSION["customer_id"])) {
    header("Location: dashboard.php");
    exit();
}

$email = "";
$error = "";

if (isset($_SESSION["login_error"])) {
    $error = $_SESSION["login_error"];
    unset($_SESSION["login_error"]);
}

if (isset($_SESSION["old_email"])) {
    $email = $_SESSION["old_email"];
    unset($_SESSION["old_email"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-body">

    <div class="auth-card">

        <h1>Welcome Back</h1>
        <p class="subtitle">Please login to your account</p>

        <?php if (!empty($error)) { ?>
            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php } ?>

        <form id="loginForm"
              action="../Controller/loginValidation.php"
              method="POST"
              novalidate>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       placeholder="you@example.com"
                       value="<?php echo htmlspecialchars($email); ?>">
                <span class="error" id="emailError"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Enter your password">
                <span class="error" id="passwordError"></span>
            </div>

            <div class="form-row">
                <label class="checkbox">
                    <input type="checkbox" name="remember"> Remember me
                </label>

                <a href="#">Forgot password?</a>
            </div>

            <button type="submit" class="btn">Login</button>

        </form>

        <p class="switch-text">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </div>

    <script src="../Controller/js/login.js"></script>

</body>
</html>
