<?php
session_start();
include "includes/db.php";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, full_name, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id, $name, $hash);

    if (mysqli_stmt_fetch($stmt) && password_verify($password, $hash)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        header("Location: index.php");
        exit;
    } else {
        $error = "Wrong email or password.";
    }
}

include "includes/header.php";
?>
<section class="welcome">
    <h2>Welcome to Mount Zion Assembly Of God</h2>
    <p>We are a church family in Puting Bato, Cabadbaran City. Here you can find our service schedules, upcoming activities, and announcements. Please log in or create an account to enter our church portal.</p>
</section>

<h2>Login</h2>

<?php if ($error != "") { ?>
    <p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST" class="login-form">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

        <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <label class="show-password"><input type="checkbox" id="showPassword"> Show password</label>

    <button type="submit" class="button">Login</button>
</form>

<p class="form-note">No account yet? <a href="register.php">Create an account</a></p>

<?php include "includes/footer.php"; ?>