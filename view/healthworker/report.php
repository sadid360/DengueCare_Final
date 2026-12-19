<?php
include "../../control/healthworker/report_control.php";
$title = "Area report";
$section = "Health Worker";
include "../common/header.php";
?>
<p>Assigned area &middot; <?php echo htmlspecialchars($profile["division"]); ?> / <?php echo htmlspecialchars($profile["district"]); ?> / <?php echo htmlspecialchars($profile["area"]); ?></p>
<a href="history.php">My reports &rarr;</a>
<?php if ($published) { ?>
<section class="panel"><h2>Approved &middot; <?php echo htmlspecialchars($date); ?></h2><p><?php echo htmlspecialchars($cases); ?> reported cases</p><p><?php echo htmlspecialchars($description); ?></p></section>
<?php } else { ?>
<form action="" method="post" novalidate onsubmit="return reportCheck(this, event.submitter)">
    <input type="hidden" name="token" value="<?php echo $token; ?>">
    <fieldset><legend>Daily count</legend>
    <p>Submit one aggregate count per day. Leave out names and other personal details.</p>
    <label>Report date<input type="text" placeholder="YYYY-MM-DD" name="date" value="<?php echo htmlspecialchars($date); ?>"></label>
    <span class="error"><?php echo htmlspecialchars($dateError); ?></span>
    <label>Number of reported cases<input type="text" inputmode="numeric" name="cases" value="<?php echo htmlspecialchars($cases); ?>"></label>
    <span class="error"><?php echo htmlspecialchars($casesError); ?></span>
    <label>Public description<textarea name="description"><?php echo htmlspecialchars($description); ?></textarea></label>
    <span class="error"><?php echo htmlspecialchars($descriptionError); ?></span>
    <div class="validation-message" role="alert"></div>
    <button name="save">Submit for review</button>
    </fieldset>
</form>
<?php } ?>
<?php include "../common/footer.php"; ?>
