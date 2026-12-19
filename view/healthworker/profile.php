<?php
include "../../control/healthworker/profile_control.php";
$title = "My profile";
$section = "Health Worker";
include "../common/header.php";
?>
<section class="panel"><h2>Account details</h2>
    <p><b>Username</b> &middot; <?php echo htmlspecialchars($profile["username"]); ?></p>
    <p><b>Gender</b> &middot; <?php echo htmlspecialchars($profile["gender"]); ?></p>
    <p><b>Email</b> &middot; <?php echo htmlspecialchars($profile["email"]); ?></p>
    <p><b>Designation</b> &middot; <?php echo htmlspecialchars($profile["designation"]); ?></p>
    <p><b>Organization</b> &middot; <?php echo htmlspecialchars($profile["organization"]); ?></p>
    <p><b>Employee ID</b> &middot; <?php echo htmlspecialchars($profile["workerid"]); ?></p>
    <p><b>Division</b> &middot; <?php echo htmlspecialchars($profile["division"]); ?></p>
    <p><b>District</b> &middot; <?php echo htmlspecialchars($profile["district"]); ?></p>
    <p><b>Area</b> &middot; <?php echo htmlspecialchars($profile["area"]); ?></p>
</section>
<form action="" method="post" novalidate onsubmit="return profileCheck(this)">
    <input type="hidden" name="token" value="<?php echo $token; ?>">
    <fieldset><legend>Edit profile</legend>
    <span class="error"><?php echo htmlspecialchars($detailError); ?></span>
    <label for="fullname">Full name</label>
    <input id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>">
    <span class="error"><?php echo htmlspecialchars($nameError); ?></span>
    <label for="phone">Phone</label>
    <input id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
    <span class="error"><?php echo htmlspecialchars($phoneError); ?></span>
    <label for="address">Address</label>
    <textarea id="address" name="address"><?php echo htmlspecialchars($address); ?></textarea>
    <span class="error"><?php echo htmlspecialchars($addressError); ?></span>
    <label for="education">Education</label>
    <input id="education" name="education" value="<?php echo htmlspecialchars($education); ?>">
    <label for="experience">Years of experience</label>
    <input id="experience" name="experience" value="<?php echo htmlspecialchars($experience); ?>">
    <div class="validation-message" role="alert"></div>
    <button name="update">Save profile</button>
    </fieldset>
</form>
<?php include "../common/footer.php"; ?>
