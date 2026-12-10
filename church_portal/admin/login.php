<?php
session_start();
include "../includes/db.php";

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, password FROM admins WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id, $hash);

    if (mysqli_stmt_fetch($stmt) && password_verify($password, $hash)) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $id;
        $_SESSION['admin_username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Wrong username or password.";
    }
}

include "../includes/header.php";
?>

<h2>Admin Login</h2>

<?php if ($error != "") { ?>
    <p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST" class="login-form">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required>
    <input type="password" id="password" name="password" required>

    <label class="show-password"><input type="checkbox" id="showPassword"> Show password</label>
    

    <button type="submit" class="button">Login</button>
</form>

<?php include "../includes/footer.php"; ?>