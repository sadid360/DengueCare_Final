<?php
include "../../control/doctor/profile_control.php";
$title = "My profile";
$section = "Doctor";
include "../common/header.php";
?>
<section class="panel"><h2>Account details</h2>
    <p><b>Username</b> &middot; <?php echo htmlspecialchars($profile["username"]); ?></p>
    <p><b>Gender</b> &middot; <?php echo htmlspecialchars($profile["gender"]); ?></p>
    <p><b>Date of birth</b> &middot; <?php echo htmlspecialchars($profile["dob"]); ?></p>
    <p><b>Degree</b> &middot; <?php echo htmlspecialchars($profile["degree"]); ?></p>
    <p><b>BMDC number</b> &middot; <?php echo htmlspecialchars($profile["bmdc"]); ?></p>
    <p><b>Institution</b> &middot; <?php echo htmlspecialchars($profile["institution"]); ?></p>
</section>
<form novalidate action="" method="post">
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
    <label for="specialization">Specialization</label>
    <input id="specialization" name="specialization" value="<?php echo htmlspecialchars($specialization); ?>">
    <label for="experience">Years of experience</label>
    <input id="experience" name="experience" value="<?php echo htmlspecialchars($experience); ?>">
    <label for="workplace">Hospital or workplace</label>
    <input id="workplace" name="workplace" value="<?php echo htmlspecialchars($workplace); ?>">
    <label for="chamber">Chamber address</label>
    <textarea id="chamber" name="chamber"><?php echo htmlspecialchars($chamber); ?></textarea>
    <label for="consultation">Consultation</label>
    <select id="consultation" name="consultation">
        <option <?php if ($consultation=="In-person") echo "selected"; ?>>In-person</option>
        <option <?php if ($consultation=="Online") echo "selected"; ?>>Online</option>
        <option <?php if ($consultation=="Both") echo "selected"; ?>>Both</option>
    </select>
    <button name="update">Save profile</button>
    </fieldset>
</form>
<?php include "../common/footer.php"; ?>
