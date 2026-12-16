const form = document.getElementById("loginForm");

form.addEventListener("submit", function(event) {

    clearErrors();

    let email = document.getElementById("email");
    let password = document.getElementById("password");

    let valid = true;

    if (email.value.trim() === "") {
        showError("emailError", "Email is required.");
        valid = false;
    }
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        showError("emailError", "Invalid email address.");
        valid = false;
    }

    if (password.value.trim() === "") {
        showError("passwordError", "Password is required.");
        valid = false;
    }

    if (!valid) {
        event.preventDefault();
    }

});

function showError(errorId, message) {
    document.getElementById(errorId).innerHTML = message;
}

function clearErrors() {
    let errors = document.querySelectorAll(".error");

    errors.forEach(function(item) {
        item.innerHTML = "";
    });
}