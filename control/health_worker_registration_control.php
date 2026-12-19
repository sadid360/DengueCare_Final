<?php
include_once __DIR__ . "/common/start_control.php";

$nameError=$genderError=$emailError=$phoneError=$addressError=$designationError=$organizationError=$workeridError=$educationError=$experienceError=$divisionError=$districtError=$areaError=$usernameError=$passwordError=$confirmError=$questionError=$answerError=$agreeError=$hasError="";

$fullname=$gender=$email=$phone=$address=$designation=$organization=$workerid=$education=$experience=$division=$district=$area=$username=$password=$confirm=$question=$answer="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $designation = trim($_POST["designation"] ?? "");
    $organization = trim($_POST["organization"] ?? "");
    $workerid = trim($_POST["workerid"] ?? "");
    $education = trim($_POST["education"] ?? "");
    $experience = trim($_POST["experience"] ?? "");
    $division = trim($_POST["division"] ?? "");
    $district = trim($_POST["district"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";
    $question = trim($_POST["question"] ?? "");
    $answer = trim($_POST["answer"] ?? "");

    if (empty($fullname) || strlen($fullname) < 3 || !preg_match("/^[A-Za-z ]+$/", $fullname)) {
        $nameError = "Enter a valid full name.";
        $hasError=1;
    }

    if (empty($gender) || !in_array($gender, ["Male", "Female", "Other"], true)) {
        $genderError = "Select your gender.";
        $hasError=1;
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address.";
        $hasError=1;
    }

    if (empty($phone) || !preg_match("/^01[3-9][0-9]{8}$/D", $phone)) {
        $phoneError = "Enter an 11-digit BD mobile number.";
        $hasError=1;
    }

    if (empty($address) || strlen($address) < 5) {
        $addressError = "Enter your present address.";
        $hasError=1;
    }

    if (empty($designation) || !in_array($designation, ["Health Assistant", "Community Health Worker", "Field Supervisor", "Other"], true)) {
        $designationError = "Select a valid designation.";
        $hasError=1;
    }

    if (empty($organization)) {
        $organizationError = "Organization is required.";
        $hasError=1;
    }

    if (empty($workerid) || !ctype_alnum($workerid)) {
        $workeridError = "Valid alphanumeric Employee ID is required.";
        $hasError=1;
    }

    if (empty($education)) {
        $educationError = "Education / Training is required.";
        $hasError=1;
    }

    if ($experience === "" || !validNumber($experience, 50)) {
        $experienceError = "Enter valid experience (0-50).";
        $hasError=1;
    }

    if (empty($division) || !in_array($division, ["Dhaka", "Chattogram", "Rajshahi", "Khulna", "Barishal", "Sylhet", "Rangpur", "Mymensingh"], true)) {
        $divisionError = "Select a valid division.";
        $hasError=1;
    }

    if (empty($district) || !preg_match("/^[A-Za-z ]+$/", $district)) {
        $districtError = "Enter a valid district name.";
        $hasError=1;
    }

    if (empty($area)) {
        $areaError = "Upazila / Ward / Area is required.";
        $hasError=1;
    }

    if (empty($username) || strlen($username) < 4 || !ctype_alnum($username)) {
        $usernameError = "Username must be at least 4 alphanumeric characters.";
        $hasError=1;
    }

    if (empty($password) || preg_match_all("/./us", $password)<8 || !preg_match("/[A-Z]/",$password) || !preg_match("/[a-z]/",$password) || !preg_match("/[0-9]/",$password) || !preg_match("/[!@#$%^&*]/",$password)) {
        $passwordError = "Use 8+ characters with upper and lower case, a number and a symbol (!@#$%^&*).";
        $hasError=1;
    }

    if (empty($confirm) || strcmp($password, $confirm) !== 0) {
        $confirmError = "Passwords do not match.";
        $hasError=1;
    }

    if (!in_array($question,["pet","school","city","friend"],true)) {
        $questionError = "Select a security question.";
        $hasError=1;
    }

    if (empty($answer) || strlen($answer)>72) {
        $answerError = "Enter an answer up to 72 bytes.";
        $hasError=1;
    }

    if (!isset($_POST["agree1"]) || !isset($_POST["agree2"]) || !isset($_POST["agree3"])) {
        $agreeError = "You must accept all confirmation statements.";
        $hasError=1;
    }

    if (strlen($username)>60) {
        $usernameError = "Username must contain at most 60 characters.";
        $hasError=1;
    }
    if (strlen($password)>72) {
        $passwordError = "Password is too long. Please use a shorter password.";
        $hasError=1;
    }
    if (strlen($fullname) > 150) {
        $nameError = "This value is too long. Please shorten it.";
        $hasError=1;
    }
    if (strlen($email) > 254) {
        $emailError = "This value is too long. Please shorten it.";
        $hasError=1;
    }
    if (strlen($organization) > 150) {
        $organizationError = "This value is too long. Please shorten it.";
        $hasError=1;
    }
    if (strlen($workerid) > 100) {
        $workeridError = "This value is too long. Please shorten it.";
        $hasError=1;
    }
    if (strlen($education) > 150) {
        $educationError = "This value is too long. Please shorten it.";
        $hasError=1;
    }
    if (strlen($district) > 100) {
        $districtError = "This value is too long. Please shorten it.";
        $hasError=1;
    }
    if (strlen($area) > 150) {
        $areaError = "This value is too long. Please shorten it.";
        $hasError=1;
    }
    if (empty($hasError)) {
        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $conobj->begin_transaction();
        try {
            $mydb->insertUser($conobj,"account",$fullname,$phone,$email,$username,
                password_hash($password,PASSWORD_DEFAULT),"healthworker","Pending");
            $id = $conobj->insert_id;
            $mydb->insertHealthworker($conobj,"healthworker",$id,$gender,$address,$designation,
                $organization,$workerid,$education,$experience,$division,$district,$area,
                $question,password_hash($answer,PASSWORD_DEFAULT));
            $conobj->commit();
            saved($mydb,$conobj,"../../Login/View/login.php","Registration saved. An administrator must approve your account before login.");
        } catch (mysqli_sql_exception $error) {
            $conobj->rollback();
            $mydb->closeConn($conobj);
            $message = "Could not save. Check field lengths and any duplicate username, email or registration ID.";
        }
    } else {
        $message = "Please correct the errors shown above.";
    }
}
?>
