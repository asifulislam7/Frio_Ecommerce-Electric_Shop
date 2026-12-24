
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-body">

    <div class="auth-card">

        <h1>Create Account</h1>
        <p class="subtitle">Fill in the details to register</p>

        <form id="registerForm"
              action="../Controller/registerValidation.php"
              method="POST"
              novalidate>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name">
                <span class="error" id="nameError"></span>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email">
                <span class="error" id="emailError"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="At least 6 characters">
                <span class="error" id="passwordError"></span>
            </div>

            <div class="form-group">
                <label for="confirm">Confirm Password</label>
                <input type="password" id="confirm" name="confirm" placeholder="Re-enter your password">
                <span class="error" id="confirmError"></span>
            </div>

            <div class="form-group">
                <label>Gender</label>

                <div class="radio-group">
                    <label><input type="radio" name="gender" value="male"> Male</label>
                    <label><input type="radio" name="gender" value="female"> Female</label>
                    <label><input type="radio" name="gender" value="other"> Other</label>
                </div>

                <span class="error" id="genderError"></span>
            </div>

            <div class="form-group">
                <label for="country">Country</label>

                <select id="country" name="country">
                    <option value="">-- Select country --</option>
                    <option value="bangladesh">Bangladesh</option>
                    <option value="india">India</option>
                    <option value="usa">USA</option>
                    <option value="uk">UK</option>
                    <option value="other">Other</option>
                </select>

                <span class="error" id="countryError"></span>
            </div>

            <div class="form-group">
                <label class="checkbox">
                    <input type="checkbox" id="terms" name="terms" value="yes">
                    I agree to the Terms &amp; Conditions
                </label>

                <span class="error" id="termsError"></span>
            </div>

            <button type="submit" class="btn">Register</button>

        </form>

        <p class="switch-text">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

    <script src="../Controller/js/register.js"></script>

</body>
</html>
