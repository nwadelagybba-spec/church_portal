<?php
session_start();
include "includes/db.php";

$error = "";
$success = "";
$full_name = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
        $missing = [];

    if (strlen($password) < 8) {
        $missing[] = "at least 8 characters";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $missing[] = "an uppercase letter";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $missing[] = "a number";
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $missing[] = "a symbol";
    }

    if ($full_name == "" || $email == "" || $password == "") {
        $error = "Please fill in all the boxes.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
           } elseif (count($missing) > 0) {
        $error = "Your password needs: " . implode(", ", $missing) . ".";
        $error = "Password must be at least 8 characters and include an uppercase letter, a number, and a symbol.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "This email is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($insert, "sss", $full_name, $email, $hashed);
            mysqli_stmt_execute($insert);
                        session_regenerate_id(true);
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['user_name'] = $full_name;
            $success = "Registration successful! Welcome to our church portal.";
        }
    }
}

include "includes/header.php";
?>

<h2>Create an Account</h2>

<?php if ($success != "") { ?>

    <p class="success"><?php echo $success; ?></p>
    <a href="index.php" class="button">Continue to the Portal</a>
<?php } else { ?>

    <?php if ($error != "") { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

        <form method="POST" class="login-form" id="registerForm">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <ul id="passwordRules" class="password-rules">
                    </ul>

        <p id="passwordError" class="error" hidden>Your password does not meet the requirements. Please fix the items in red.</p>
            <li id="ruleLength">At least 8 characters</li>
            <li id="ruleUpper">One uppercase letter (A-Z)</li>
            <li id="ruleNumber">One number (0-9)</li>
            <li id="ruleSymbol">One symbol (like ! @ # $ %)</li>
        </ul>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
        <small id="matchMessage"></small>

        <label class="show-password"><input type="checkbox" id="showPassword"> Show password</label>

        <button type="submit" class="button">Register</button>
    </form>
    <p class="form-note">Already have an account? <a href="user_login.php">Login here</a></p>

<?php } ?>

<?php include "includes/footer.php"; ?>