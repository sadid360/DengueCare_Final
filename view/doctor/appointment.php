<?php
include "../../control/doctor/appointment_control.php";
$title = "Appointments";
$section = "Doctor";
include "../common/header.php";
?>
<p>All consultation hours use Dhaka time. Past accepted visits show the booking decision only. Attendance is not recorded.</p>
<?php foreach (["Pending requests"=>$requests,"Upcoming schedule"=>$schedule,"Consultation history"=>$history] as $heading=>$result) { ?>
<h2><?php echo htmlspecialchars($heading); ?></h2>
<?php if (!$result->num_rows) echo "<p>No entries.</p>"; ?>
<?php while ($row=$result->fetch_assoc()) { ?>
<section class="panel">
    <span class="badge"><?php echo htmlspecialchars($row["status"]); ?></span>
    <h3><?php echo htmlspecialchars($row["fullname"]); ?> &middot; <?php echo htmlspecialchars($row["phone"]); ?></h3>
    <p><?php echo htmlspecialchars($row["visitdate"]); ?> &middot; <?php echo htmlspecialchars($row["hours"]); ?></p>
    <p><?php echo htmlspecialchars($row["reason"]); ?></p>
    <?php if ($row["status"]=="Pending") { ?>
    <form novalidate method="post" action="">
        <input type="hidden" name="token" value="<?php echo $token; ?>"> <input type="hidden" name="id" value="<?php echo (int)$row["id"]; ?>">
        <?php if ($row["visitdate"]>=$today) { ?>
            <button name="decision" value="Accepted">Accept</button>
        <?php } ?>
        <button class="danger" name="decision" value="Rejected">Reject</button>
    </form>
    <?php } ?>
</section>
<?php } } ?>
<?php include "../common/footer.php"; ?>
