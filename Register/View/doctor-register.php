<?php include "../../control/doctor_registration_control.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DengueCare - Doctor Registration</title>
    <link rel="stylesheet" href="../../css/doctor.css?v=3">
</head>

<body class="original" data-today="<?php echo $today; ?>">

    <div class="fixed-heading">
        <center>
            <h2>Doctor Registration</h2>
        </center>

        <p class="navigation" align="right">
            <a href="home.php">Registration Options</a> |
            <a href="../../Homepage/View/home.php">Home</a> |
            <a href="../../Login/View/login.php">Login</a>
        </p>
    </div>

    <form id="doctorForm" action="" method="post" onsubmit="return myVal()" onreset="clearErrors()" novalidate>
        <input type="hidden" name="token" value="<?php echo $token; ?>">
        <p id="formerror" class="validation-message" role="alert"></p>

        <fieldset>
            <legend>Personal Information</legend>

            <table>
                <tr>
                    <td><label for="fullname">Name:</label></td>
                    <td>
                        <input type="text" id="fullname" name="fullname" onkeyup="checkName()" oninput="checkName()"
                               value="<?php echo htmlspecialchars($fullname); ?>">
                        <span id="name-error" class="validation-message"><?php echo $nameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td>Gender:</td>
                    <td>
                        <input type="radio" name="gender" onchange="checkGender()" value="Male"
                               <?php echo ($gender === "Male") ? "checked" : ""; ?>> Male

                        <input type="radio" name="gender" onchange="checkGender()" value="Female"
                               <?php echo ($gender === "Female") ? "checked" : ""; ?>> Female

                        <input type="radio" name="gender" onchange="checkGender()" value="Other"
                               <?php echo ($gender === "Other") ? "checked" : ""; ?>> Other

                        <span id="gender-error" class="validation-message"><?php echo $genderError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="dob">Date of Birth:</label></td>
                    <td>
                        <input type="date" id="dob" name="dob" onchange="checkDOB()"
                               
                               value="<?php echo htmlspecialchars($dob); ?>">
                        <span id="dob-error" class="validation-message"><?php echo $dobError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="phone">Phone:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone" onkeyup="checkPhone()" oninput="checkPhone()"
                               value="<?php echo htmlspecialchars($phone); ?>">
                        <span id="phone-error" class="validation-message"><?php echo $phoneError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="address">Address:</label></td>
                    <td>
                        <textarea id="address" name="address" onkeyup="checkAddress()" oninput="checkAddress()"
                                  rows="3" cols="30"><?php echo htmlspecialchars($address); ?></textarea>
                        <span id="address-error" class="validation-message"><?php echo $addressError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Professional Information</legend>

            <table>
                <tr>
                    <td><label for="degree">Medical Degree:</label></td>
                    <td>
                        <select id="degree" name="degree" onchange="checkDegree()">
                            <option value="">Select</option>
                            <option value="MBBS" <?php echo ($degree === "MBBS") ? "selected" : ""; ?>>MBBS</option>
                            <option value="BDS" <?php echo ($degree === "BDS") ? "selected" : ""; ?>>BDS</option>
                            <option value="Other" <?php echo ($degree === "Other") ? "selected" : ""; ?>>Other</option>
                        </select>
                        <span id="degree-error" class="validation-message"><?php echo $degreeError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="specialization">Specialization:</label></td>
                    <td>
                        <input type="text" id="specialization"
                               name="specialization" onkeyup="checkSpecialization()" oninput="checkSpecialization()"
                               value="<?php echo htmlspecialchars($specialization); ?>">
                        <span id="specialization-error" class="validation-message"><?php echo $specializationError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="bmdc">BMDC Registration Number:</label></td>
                    <td>
                        <input type="text" id="bmdc" name="bmdc" onkeyup="checkBMDC()" oninput="checkBMDC()"
                               value="<?php echo htmlspecialchars($bmdc); ?>">
                        <span id="bmdc-error" class="validation-message"><?php echo $bmdcError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="experience">Years of Experience:</label></td>
                    <td>
                        <input type="text" inputmode="numeric" id="experience"
                               name="experience" onkeyup="checkExperience()" oninput="checkExperience()"
                               value="<?php echo htmlspecialchars($experience); ?>">
                        <span id="experience-error" class="validation-message"><?php echo $experienceError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="institution">Medical Institution:</label></td>
                    <td>
                        <input type="text" id="institution"
                               name="institution" onkeyup="checkInstitution()" oninput="checkInstitution()"
                               value="<?php echo htmlspecialchars($institution); ?>">
                        <span id="institution-error" class="validation-message"><?php echo $institutionError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Workplace &amp; Availability</legend>

            <table>
                <tr>
                    <td><label for="workplace">Hospital / Clinic:</label></td>
                    <td>
                        <input type="text" id="workplace" name="workplace" onkeyup="checkWorkplace()" oninput="checkWorkplace()"
                               value="<?php echo htmlspecialchars($workplace); ?>">
                        <span id="workplace-error" class="validation-message"><?php echo $workplaceError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="chamber">Chamber Address:</label></td>
                    <td>
                        <textarea id="chamber" name="chamber" onkeyup="checkChamber()" oninput="checkChamber()"
                                  rows="3" cols="30"><?php echo htmlspecialchars($chamber); ?></textarea>
                        <span id="chamber-error" class="validation-message"><?php echo $chamberError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="consultation">Consultation Type:</label></td>
                    <td>
                        <select id="consultation" name="consultation" onchange="checkConsultation()">
                            <option value="">Select</option>
                            <option value="In-person" <?php echo ($consultation === "In-person") ? "selected" : ""; ?>>In-person</option>
                            <option value="Online" <?php echo ($consultation === "Online") ? "selected" : ""; ?>>Online</option>
                            <option value="Both" <?php echo ($consultation === "Both") ? "selected" : ""; ?>>Both</option>
                        </select>
                        <span id="consultation-error" class="validation-message"><?php echo $consultationError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="days">Available Days:</label></td>
                    <td>
                        <input type="text" id="days" placeholder="Monday, Thursday" name="days" onkeyup="checkDays()" oninput="checkDays()"
                               value="<?php echo htmlspecialchars($days); ?>">
                        <span id="days-error" class="validation-message"><?php echo $daysError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="hours">Available Hours:</label></td>
                    <td>
                        <input type="text" id="hours" placeholder="09:00-13:00" name="hours" onkeyup="checkHours()" oninput="checkHours()"
                               value="<?php echo htmlspecialchars($hours); ?>">
                        <span id="hours-error" class="validation-message"><?php echo $hoursError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Account Details</legend>

            <table>
                <tr>
                    <td><label for="username">Username:</label></td>
                    <td>
                        <input type="text" id="username" name="username" onkeyup="checkUsername()" oninput="checkUsername()"
                               value="<?php echo htmlspecialchars($username); ?>">
                        <span id="username-error" class="validation-message"><?php echo $usernameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <small>Use 8+ characters with uppercase, lowercase and a number.</small>
                        <input type="password" id="password" name="password" onkeyup="checkPassword()" oninput="checkPassword()">
                        <span id="password-error" class="validation-message"><?php echo $passwordError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Confirmation</legend>

            <p>
                <input type="checkbox" id="declaration"
                       name="declaration" onchange="checkDeclaration()"
                       <?php echo ($declaration === "on") ? "checked" : ""; ?>>

                <label for="declaration">
                    I confirm that the information provided is accurate.
                </label>

                <span id="declaration-error" class="validation-message"><?php echo $declarationError; ?></span>
            </p>

            <center>
                <input type="submit" name="submit" value="Submit">
                <input type="reset" value="Reset">
            </center>
        </fieldset>

        <p id="doctor-message" class="validation-message"><?php echo htmlspecialchars($message); ?></p>

    </form>

    <p align="center">
        Doctor details should be verified before account activation.
    </p>

    <script src="../../js/doctor-register.js?v=live1"></script>
    <script src="../../js/myjs.js?v=2"></script>
</body>
</html>
