<?php
include "../../control/doctor/dashboard_control.php";
$title = "Doctor dashboard";
$section = "Doctor";
include "../common/header.php";
?>
<h2>Welcome, <?php echo htmlspecialchars($user["fullname"]); ?></h2>
<p><?php echo htmlspecialchars($pending->num_rows); ?> pending &middot; <?php echo htmlspecialchars($schedule->num_rows); ?> scheduled &middot; <?php echo htmlspecialchars($availability->num_rows); ?> consulting windows</p>
<div class="feature-grid">
    <a class="panel card" href="appointment.php"><h2>Appointments &rarr;</h2><p>Review requests, upcoming visits and past decisions.</p></a>
    <a class="panel card" href="availability.php"><h2>Availability &rarr;</h2><p>Set your weekly days and consultation hours.</p></a>
    <a class="panel card" href="profile.php"><h2>Professional profile &rarr;</h2><p>Edit your chamber, hospital and contact information.</p></a>
</div>
<?php include "../common/footer.php"; ?>
