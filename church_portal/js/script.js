// 1. Show or hide the password
const showPassword = document.getElementById("showPassword");

if (showPassword) {
    showPassword.addEventListener("change", function () {
        const boxes = document.querySelectorAll('input[name="password"], input[name="confirm_password"]');

        boxes.forEach(function (box) {
            if (showPassword.checked) {
                box.type = "text";
            } else {
                box.type = "password";
            }
        });
    });
}

// 2. Check if the two passwords match (register page)
const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirm_password");
const matchMessage = document.getElementById("matchMessage");

function checkMatch() {
    if (confirmPassword.value === "") {
        matchMessage.textContent = "";
    } else if (password.value === confirmPassword.value) {
        matchMessage.textContent = "Passwords match";
        matchMessage.style.color = "green";
    } else {
        matchMessage.textContent = "Passwords do not match";
        matchMessage.style.color = "red";
    }
}

if (password && confirmPassword && matchMessage) {
    password.addEventListener("input", checkMatch);
    confirmPassword.addEventListener("input", checkMatch);
}

// 3. Password rules (register page)
const passwordRules = document.getElementById("passwordRules");
const passwordError = document.getElementById("passwordError");
const registerForm = document.getElementById("registerForm");

function setRule(id, passed) {
    const item = document.getElementById(id);

    item.classList.remove("ok", "bad");

    if (passed) {
        item.classList.add("ok");
    } else {
        item.classList.add("bad");
    }
}

function checkRules() {
    const value = password.value;

    const hasLength = value.length >= 8;
    const hasUpper = /[A-Z]/.test(value);
    const hasNumber = /[0-9]/.test(value);
    const hasSymbol = /[^A-Za-z0-9]/.test(value);

    setRule("ruleLength", hasLength);
    setRule("ruleUpper", hasUpper);
    setRule("ruleNumber", hasNumber);
    setRule("ruleSymbol", hasSymbol);

    return hasLength && hasUpper && hasNumber && hasSymbol;
}

if (password && passwordRules && passwordError) {
    password.addEventListener("input", function () {
        if (checkRules()) {
            passwordError.hidden = true;
        }
    });
}

if (registerForm && passwordRules && passwordError) {
    registerForm.addEventListener("submit", function (event) {
        if (!checkRules()) {
            event.preventDefault();
            passwordError.hidden = false;
            password.focus();
        } else {
            passwordError.hidden = true;
        }
    });
}