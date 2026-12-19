<?php
include "../../control/healthworker/dashboard_control.php";
$title = "Health Worker dashboard";
$section = "Health Worker";
include "../common/header.php";
?>
<h2>Welcome, <?php echo htmlspecialchars($user["fullname"]); ?></h2>
<p>Assigned to <?php echo htmlspecialchars($profile["area"]); ?>, <?php echo htmlspecialchars($profile["district"]); ?>, <?php echo htmlspecialchars($profile["division"]); ?></p>
<p><?php echo htmlspecialchars($stats["total"]); ?> submitted &middot; <?php echo htmlspecialchars($stats["waiting"]); ?> pending &middot; <?php echo htmlspecialchars($stats["published"]); ?> approved</p>
<div class="feature-grid">
    <a class="panel card" href="report.php"><h2>Submit a report &rarr;</h2><p>Record a daily case count for your assigned area.</p></a>
    <a class="panel card" href="history.php"><h2>Report history &rarr;</h2><p>Find, edit or remove your unpublished reports.</p></a>
    <a class="panel card" href="profile.php"><h2>My profile &rarr;</h2><p>Review your assignment and update contact details.</p></a>
    <a class="panel card" href="../common/information.php"><h2>Dengue awareness &rarr;</h2><p>Read prevention and symptom guidance.</p></a>
</div>
<?php include "../common/footer.php"; ?>
