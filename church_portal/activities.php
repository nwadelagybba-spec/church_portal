<?php
include "includes/db.php";
include "includes/header.php";

$sql = "SELECT * FROM activities WHERE event_date >= CURDATE() ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);
?>

<h2>Upcoming Activities and Events</h2>

<?php if (mysqli_num_rows($result) > 0) { ?>
    <div class="activity-grid">

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="activity-card">

                <?php if ($row['image']) { ?>
                    <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
                         alt="<?php echo htmlspecialchars($row['title']); ?>">
                <?php } else { ?>
                    <div class="no-image">No picture</div>
                <?php } ?>

                <div class="activity-info">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p class="activity-meta">
                        <?php echo date("F j, Y", strtotime($row['event_date'])); ?>
                        | <?php echo htmlspecialchars($row['location']); ?>
                    </p>
                    <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                </div>

            </div>
        <?php } ?>

    </div>
<?php } else { ?>
    <p>No upcoming activities yet.</p>
<?php } ?>

<?php include "includes/footer.php"; ?>