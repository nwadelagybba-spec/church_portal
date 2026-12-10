<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = "/church_portal/";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mt. Zion AG | Church Portal</title>
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
</head>
<body>

<header class="site-header">
    <h1>Mt. Zion AG</h1>
    <p class="tagline">Your Church Family, Online: Schedules, Activities, and Announcements</p>
           <nav>
        <?php if (isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) { ?>
            <a href="<?php echo $base; ?>index.php">Welcome</a>
            <a href="<?php echo $base; ?>about.php">About</a>
            <a href="<?php echo $base; ?>schedules.php">Schedules</a>
            <a href="<?php echo $base; ?>activities.php">Activities</a>
            <a href="<?php echo $base; ?>announcements.php">Announcements</a>
            <a href="<?php echo $base; ?>contact.php">Contact</a>

            <?php if (isset($_SESSION['user_id'])) { ?>
                <a href="<?php echo $base; ?>user_logout.php">Logout</a>
            <?php } else { ?>
                <a href="<?php echo $base; ?>admin/logout.php">Logout</a>
            <?php } ?>
        <?php } else { ?>
            <a href="<?php echo $base; ?>user_login.php">Login</a>
        <?php } ?>

        <a href="<?php echo $base; ?>admin/login.php">Admin</a>
    </nav> 
</header>

<main>