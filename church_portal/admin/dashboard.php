<?php
include "../includes/auth.php";
include "../includes/db.php";
include "../includes/header.php";

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM schedules");
$count_schedules = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM activities");
$count_activities = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM announcements");
$count_announcements = mysqli_fetch_assoc($result)['total'];
?>

<h2>Admin Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>

<div class="dashboard-grid">

    <div class="dash-card">
        <h3>Schedules</h3>
        <p class="count"><?php echo $count_schedules; ?></p>
        <a href="schedules.php" class="button">Manage Schedules</a>
    </div>

    <div class="dash-card">
        <h3>Activities</h3>
        <p class="count"><?php echo $count_activities; ?></p>
        <a href="activities.php" class="button">Manage Activities</a>
    </div>

    <div class="dash-card">
        <h3>Announcements</h3>
        <p class="count"><?php echo $count_announcements; ?></p>
        <a href="announcements.php" class="button">Manage Announcements</a>
    </div>

</div>

<a href="logout.php" class="button logout">Logout</a>

<?php include "../includes/footer.php"; ?>