<?php
include "includes/db.php";
include "includes/header.php";

$sql = "SELECT * FROM schedules
        ORDER BY FIELD(day, 'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), time";
$result = mysqli_query($conn, $sql);
?>

<h2>Mass and Service Schedules</h2>

<?php if (mysqli_num_rows($result) > 0) { ?>
    <table class="schedule-table">
        <tr>
            <th>Service</th>
            <th>Day</th>
            <th>Time</th>
            <th>Venue</th>
            <th>Notes</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo htmlspecialchars($row['day']); ?></td>
                <td><?php echo date("g:i A", strtotime($row['time'])); ?></td>
                <td><?php echo htmlspecialchars($row['venue']); ?></td>
                <td><?php echo $row['notes'] ? htmlspecialchars($row['notes']) : "-"; ?></td>
            </tr>
        <?php } ?>
    </table>
<?php } else { ?>
    <p>No schedules yet.</p>
<?php } ?>

<?php include "includes/footer.php"; ?>