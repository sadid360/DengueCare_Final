<?php include "../../control/login_control.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DengueCare - Login</title>
    <link rel="stylesheet" href="../../css/common.css?v=3">
    <link rel="stylesheet" href="../../css/forms.css?v=3">
    <link rel="stylesheet" href="../../css/login.css?v=3">
</head>

<body class="original">

    <h2 align="center">DengueCare Login</h2>

    <p align="right">
        <a href="../../Homepage/View/home.php">Home</a> |
        <a href="../../Register/View/home.php">Register</a>
    </p>

    <form id="loginForm" action="" method="post" onsubmit="return myVal()" onreset="clearErrors()" novalidate>
        <input type="hidden" name="token" value="<?php echo $token; ?>">
        <p id="formerror" class="validation-message" role="alert"></p>

        <fieldset>
            <legend>Account Details</legend>

            <table>

                <tr>
                    <td>
                        <label for="username">Username or Email:</label>
                    </td>
                    <td>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
                        <span id="username-error" class="validation-message"><?php echo $usernameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="password">Password:</label>
                    </td>
                    <td>
                        <input type="password" id="password" name="password">
                        <span id="password-error" class="validation-message"><?php echo $passwordError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="role">Account Type:</label>
                    </td>
                    <td>
                        <select id="role" name="role">

                            <option value="">Select</option>
                            <option value="Patient / User" <?php echo ($role === "Patient / User") ? "selected" : ""; ?>>Patient / User</option>
                            <option value="Doctor" <?php echo ($role === "Doctor") ? "selected" : ""; ?>>Doctor</option>
                            <option value="Health Worker" <?php echo ($role === "Health Worker") ? "selected" : ""; ?>>Health Worker</option>

                        </select>

                        <span id="role-error" class="validation-message"><?php echo $roleError; ?></span>
                    </td>
                </tr>

            </table>

            <br>

            <center>
                <label><input type="checkbox" name="remember" <?php if (isset($_COOKIE["dc_login"])) echo "checked"; ?>> Remember Me</label><br><br>
                <input type="submit" name="submit" value="Login">
                <input type="reset" value="Reset">
            </center>

        </fieldset>

        <p id="login-message" class="validation-message"><?php echo htmlspecialchars($message); ?></p>

    </form>

    <p align="center">
        Doctors sign in with their username. Remember Me saves only your login name for seven days.
    </p>

    <script src="../../js/login.js"></script>
    <script src="../../js/myjs.js?v=2"></script>
</body>
</html>
