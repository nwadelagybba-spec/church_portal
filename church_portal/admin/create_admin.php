<?php
include "../includes/db.php";

$username = "admin@mtzion.com";
$password = "admin123";

$hashed = password_hash($password, PASSWORD_DEFAULT);

$check = mysqli_prepare($conn, "SELECT id FROM admins WHERE username = ?");
mysqli_stmt_bind_param($check, "s", $username);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    echo "Admin account already exists.";
} else {
    $insert = mysqli_prepare($conn, "INSERT INTO admins (username, password) VALUES (?, ?)");
    mysqli_stmt_bind_param($insert, "ss", $username, $hashed);
    mysqli_stmt_execute($insert);
    echo "Admin account created! You can now log in.";
}
?>