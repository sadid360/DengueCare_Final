<?php
include "../../control/doctor/availability_control.php";
$title = "Consultation hours";
$section = "Doctor";
include "../common/header.php";
?>
<p>Enter full weekday names separated by commas and one 24-hour time range in Dhaka time. Each window can serve multiple patients. You decide which requests to accept.</p>
<form novalidate action="" method="post"><fieldset><legend>Add availability</legend>
    <input type="hidden" name="token" value="<?php echo $token; ?>">
    <label>Weekdays<input name="days" placeholder="Monday, Wednesday"></label>
    <label>Hours<input name="hours" placeholder="09:00-13:00"></label>
    <button name="save">Add hours</button>
</fieldset></form>
<h2>Weekly availability</h2>
<?php while ($row=$result->fetch_assoc()) { ?>
<form novalidate action="" method="post" class="panel">
    <input type="hidden" name="token" value="<?php echo $token; ?>"> <input type="hidden" name="id" value="<?php echo (int)$row["id"]; ?>">
    <label>Weekdays<input name="days" placeholder="Monday, Wednesday" value="<?php echo htmlspecialchars($row["days"]); ?>"></label>
    <label>Hours<input name="hours" placeholder="09:00-13:00" value="<?php echo htmlspecialchars($row["hours"]); ?>"></label>
    <button name="save">Update</button>
    <button name="delete" class="danger">Remove</button>
</form>
<?php } ?>
<?php include "../common/footer.php"; ?>
