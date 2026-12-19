<?php
include "../../control/health_worker_registration_control.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Health Worker Registration - DengueCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/healthworker.css">
</head>

<body class="original">

    <center>
        <h2>DengueCare - Health Worker Registration</h2>
    </center>

    <p align="center" class="navigation">
        <a href="home.php">Registration Options</a> |
        <a href="../../Homepage/View/home.php">Home</a> |
        <a href="../../Login/View/login.php">Login</a>
    </p>

<form method="POST" action="" onreset="clearErrors()" novalidate>
        <input type="hidden" name="token" value="<?php echo $token; ?>">
        <p id="formerror" class="validation-message" role="alert"></p>
        <!-- Personal Information -->
        <fieldset>
            <legend>Personal Information</legend>

            <table>
                <tr>
                    <td><label for="fullname">Full Name:</label></td>
                    <td>
                        <input type="text" id="fullname" name="fullname"
                               value="<?php echo htmlspecialchars($fullname); ?>"
                               onkeyup="nameCheck()">
                        <p id="nameerror"><?php echo $nameError; ?></p>
                    </td>

                    <td><label>Gender:</label></td>
                    <td class="gender-options">
                        <input type="radio" id="male" name="gender" value="Male"
                               <?php if ($gender === "Male") echo "checked"; ?>
                               onchange="genderCheck()">
                        <label for="male">Male</label>

                        <input type="radio" id="female" name="gender" value="Female"
                               <?php if ($gender === "Female") echo "checked"; ?>
                               onchange="genderCheck()">
                        <label for="female">Female</label>

                        <input type="radio" id="other" name="gender" value="Other"
                               <?php if ($gender === "Other") echo "checked"; ?>
                               onchange="genderCheck()">
                        <label for="other">Other</label>

                        <p id="gendererror"><?php echo $genderError; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="email">Email:</label></td>
                    <td>
                        <input type="email" id="email" name="email"
                               value="<?php echo htmlspecialchars($email); ?>"
                               onkeyup="emailCheck()">
                        <p id="emailerror"><?php echo $emailError; ?></p>
                    </td>

                    <td><label for="phone">Phone:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone"
                               value="<?php echo htmlspecialchars($phone); ?>"
                               onkeyup="phoneCheck()">
                        <p id="phoneerror"><?php echo $phoneError; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="address">Present Address:</label></td>
                    <td colspan="3">
                        <textarea id="address" name="address"
                                  rows="3" cols="30"><?php echo htmlspecialchars($address); ?></textarea><p id="addresserror"><?php echo $addressError; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>


        <!-- Work Information -->
        <fieldset>
            <legend>Work Information</legend>

            <table>
                <tr>
                    <td><label for="designation">Designation:</label></td>
                    <td>
                        <select id="designation" name="designation"
                                onchange="designationCheck()">
                            <option value="">Select</option>
                            <option value="Health Assistant" <?php if ($designation === "Health Assistant") echo "selected"; ?>>Health Assistant</option>
                            <option value="Community Health Worker" <?php if ($designation === "Community Health Worker") echo "selected"; ?>>Community Health Worker</option>
                            <option value="Field Supervisor" <?php if ($designation === "Field Supervisor") echo "selected"; ?>>Field Supervisor</option>
                            <option value="Other" <?php if ($designation === "Other") echo "selected"; ?>>Other</option>
                        </select>
                        <p id="designationerror"><?php echo $designationError; ?></p>
                    </td>

                    <td><label for="organization">Organization:</label></td>
                    <td>
                        <input type="text" id="organization" name="organization"
                               value="<?php echo htmlspecialchars($organization); ?>"
                               onkeyup="organizationCheck()">
                        <p id="organizationerror"><?php echo $organizationError; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="workerid">Employee ID:</label></td>
                    <td>
                        <input type="text" id="workerid" name="workerid"
                               value="<?php echo htmlspecialchars($workerid); ?>"
                               onkeyup="workeridCheck()">
                        <p id="workeriderror"><?php echo $workeridError; ?></p>
                    </td>

                    <td><label for="education">Education / Training:</label></td>
                    <td>
                        <input type="text" id="education" name="education"
                               value="<?php echo htmlspecialchars($education); ?>"
                               onkeyup="educationCheck()">
                        <p id="educationerror"><?php echo $educationError; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="experience">Years of Experience:</label></td>
                    <td>
                        <input type="number" id="experience" name="experience"
                               min="0" max="50"
                               value="<?php echo htmlspecialchars($experience); ?>"
                               onkeyup="experienceCheck()">
                        <p id="experienceerror"><?php echo $experienceError; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>


        <!-- Assigned Area -->
        <fieldset>
            <legend>Assigned Area (area where you will update dengue cases)</legend>

            <table>
                <tr>
                    <td><label for="division">Division:</label></td>
                    <td>
                        <select id="division" name="division"
                                onchange="divisionCheck()">
                            <option value="">Select</option>
                            <option value="Dhaka" <?php if ($division === "Dhaka") echo "selected"; ?>>Dhaka</option>
                            <option value="Chattogram" <?php if ($division === "Chattogram") echo "selected"; ?>>Chattogram</option>
                            <option value="Rajshahi" <?php if ($division === "Rajshahi") echo "selected"; ?>>Rajshahi</option>
                            <option value="Khulna" <?php if ($division === "Khulna") echo "selected"; ?>>Khulna</option>
                            <option value="Barishal" <?php if ($division === "Barishal") echo "selected"; ?>>Barishal</option>
                            <option value="Sylhet" <?php if ($division === "Sylhet") echo "selected"; ?>>Sylhet</option>
                            <option value="Rangpur" <?php if ($division === "Rangpur") echo "selected"; ?>>Rangpur</option>
                            <option value="Mymensingh" <?php if ($division === "Mymensingh") echo "selected"; ?>>Mymensingh</option>
                        </select>
                        <p id="divisionerror"><?php echo $divisionError; ?></p>
                    </td>

                    <td><label for="district">District:</label></td>
                    <td>
                        <input type="text" id="district" name="district"
                               value="<?php echo htmlspecialchars($district); ?>"
                               onkeyup="districtCheck()">
                        <p id="districterror"><?php echo $districtError; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="area">Upazila / Ward / Area:</label></td>
                    <td colspan="3">
                        <input type="text" id="area" name="area"
                               value="<?php echo htmlspecialchars($area); ?>"
                               onkeyup="areaCheck()">
                        <p id="areaerror"><?php echo $areaError; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>


        <!-- Account Details -->
        <fieldset>
            <legend>Account Details</legend>

            <table>
                <tr>
                    <td><label for="username">Username:</label></td>
                    <td>
                        <input type="text" id="username" name="username"
                               value="<?php echo htmlspecialchars($username); ?>"
                               onkeyup="usernameCheck()">
                        <p id="usernameerror"><?php echo $usernameError; ?></p>
                    </td>

                    <td><label for="password">Password:</label></td>
                    <td>
                        <small>8+ characters, uppercase, lowercase, number and a symbol (!@#$%^&amp;*).</small>
                        <input type="password" id="password" name="password"
                               onkeyup="passwordCheck()">
                        <p id="passworderror"><?php echo $passwordError; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="confirm">Confirm Password:</label></td>
                    <td>
                        <input type="password" id="confirm" name="confirm"
                               onkeyup="confirmCheck()">
                        <p id="confirmerror"><?php echo $confirmError; ?></p>
                    </td>

                    <td><label for="question">Security Question:</label></td>
                    <td>
                        <select id="question" name="question"
                                onchange="questionCheck()">
                            <option value="">Select</option>
                            <option value="pet" <?php if ($question === "pet") echo "selected"; ?>>What was the name of your first pet?</option>
                            <option value="school" <?php if ($question === "school") echo "selected"; ?>>What is the name of your primary school?</option>
                            <option value="city" <?php if ($question === "city") echo "selected"; ?>>In which city were you born?</option>
                            <option value="friend" <?php if ($question === "friend") echo "selected"; ?>>What is your best friend's name?</option>
                        </select>
                        <p id="questionerror"><?php echo $questionError; ?></p>
                    </td>
                </tr>

                <tr>
                    <td><label for="answer">Answer:</label></td>
                    <td colspan="3">
                        <input type="password" id="answer" name="answer"
                               maxlength="72"
                               onkeyup="answerCheck()">
                        <p id="answererror"><?php echo $answerError; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>


        <!-- Confirmation -->
        <fieldset>
            <legend>Confirmation</legend>

            <table>
                <tr>
                    <td>
                        <input type="checkbox" id="agree1" name="agree1"
                               <?php if (isset($_POST["agree1"])) echo "checked"; ?>
                               onchange="agreeCheck()">
                        <label for="agree1">
                            I confirm that my organization and employee ID are correct.
                        </label>
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="checkbox" id="agree2" name="agree2"
                               <?php if (isset($_POST["agree2"])) echo "checked"; ?>
                               onchange="agreeCheck()">
                        <label for="agree2">
                            I understand my account will be activated only after Admin approval.
                        </label>
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="checkbox" id="agree3" name="agree3"
                               <?php if (isset($_POST["agree3"])) echo "checked"; ?>
                               onchange="agreeCheck()">
                        <label for="agree3">
                            I agree to keep patient and case information confidential.
                        </label>
                    </td>
                </tr>
            </table>

            <p id="agreeerror"><?php echo $agreeError; ?></p>
            <p id="success" class="validation-message" style="color: red;"><?php echo htmlspecialchars($message); ?></p>

            <br>

            <center>
                <button type="submit" name="submit">Submit</button>
                <button type="reset" onclick="clearMessages()">Reset</button>
            </center>
        </fieldset>

    </form>

    <p align="center">
        Health Worker accounts are activated after Admin approval.
        
    </p>

    <p align="center">
        <a href="../../Homepage/View/home.php">Back to Home</a> |
        <a href="../../Login/View/login.php">Login</a>
    </p>

<script src="../../js/health-worker.js"></script>    <script src="../../js/myjs.js"></script>
</body>
</html>