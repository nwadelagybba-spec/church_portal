<?php
include "includes/db.php";
include "includes/header.php";

$sql = "SELECT * FROM announcements ORDER BY date_posted DESC LIMIT 3";
$result = mysqli_query($conn, $sql);
?>

<section class="welcome">
    <h2>Welcome to Our Church</h2>
    <p>We are glad you are here. Visit our website to see our mass schedules, upcoming activities, and the latest announcements.</p>
</section>

<section>
    <h2>Latest Announcements</h2>

    <?php if (mysqli_num_rows($result) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <small>Posted on <?php echo date("F j, Y", strtotime($row['date_posted'])); ?></small>
                <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No announcements yet.</p>
    <?php } ?>

    <a href="announcements.php" class="button">View all announcements</a>
</section>

<?php include "includes/footer.php"; ?>