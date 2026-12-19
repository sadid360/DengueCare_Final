<?php
include "../../control/healthworker/history_control.php";
$title = "My reports";
$section = "Health Worker";
include "../common/header.php";
?>
<a href="report.php">New report &rarr;</a>
<form class="filters" method="get" novalidate onsubmit="return dateSearchCheck(this)">
    <label>Area or description<input name="key" value="<?php echo htmlspecialchars($key); ?>"></label>
    <label><span class="validation-message" role="alert"></span>Report date<input type="text" placeholder="YYYY-MM-DD" name="date" value="<?php echo htmlspecialchars($date); ?>"></label>
    <button>Search</button>
</form>
<?php if (!$result->num_rows) echo "<p>No reports found.</p>"; ?>
<?php while ($row=$result->fetch_assoc()) { ?>
<section class="panel">
    <span class="badge"><?php echo htmlspecialchars($row["status"]); ?></span>
    <h3><?php echo htmlspecialchars($row["area"]); ?> &middot; <?php echo htmlspecialchars($row["reportdate"]); ?> &middot; <?php echo htmlspecialchars($row["cases"]); ?> cases</h3>
    <p><?php echo htmlspecialchars($row["description"]); ?></p>
    <a href="report.php?id=<?php echo htmlspecialchars($row["id"]); ?>">View details<?php if ($row["status"]!="Approved") echo " or edit"; ?></a>
    <?php if ($row["status"]!="Approved") { ?>
    <form method="post" action="" novalidate>
        <input type="hidden" name="token" value="<?php echo $token; ?>"> <input type="hidden" name="id" value="<?php echo (int)$row["id"]; ?>">
        <button class="danger" name="delete">Delete report</button>
    </form>
    <?php } ?>
</section>
<?php } ?>
<?php include "../common/footer.php"; ?>
