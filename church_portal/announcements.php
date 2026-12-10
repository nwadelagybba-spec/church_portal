<?php
include "includes/db.php";
include "includes/header.php";

$sql = "SELECT * FROM announcements ORDER BY date_posted DESC";
$result = mysqli_query($conn, $sql);
?>

<h2>Announcements</h2>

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

<?php include "includes/footer.php"; ?>