<?php
$requiredRole = "doctor";
include __DIR__ . "/../common/session_control.php";
$profile = $mydb->getDoctorByID($conobj,"doctor",$userid)->fetch_assoc();
$hasError=$nameError=$phoneError=$addressError=$detailError="";
$fullname = $profile["fullname"];
$phone = $profile["phone"];
$address = $profile["address"];
$specialization = $profile["specialization"];
$experience = $profile["experience"];
$workplace = $profile["workplace"];
$chamber = $profile["chamber"];
$consultation = $profile["consultation"];
if (isset($_POST["update"])) {
    $fullname = trim($_POST["fullname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $experience = trim($_POST["experience"] ?? "");
    $workplace = trim($_POST["workplace"] ?? "");
    $chamber = trim($_POST["chamber"] ?? "");
    $consultation = trim($_POST["consultation"] ?? "");
    if (!preg_match("/^[a-zA-Z ]{3,150}$/D",$fullname)) {
        $nameError="Use 3-150 letters and spaces.";
        $hasError=1;
    }
    if (!preg_match("/^01[3-9][0-9]{8}$/D",$phone)) {
        $phoneError="Enter a valid Bangladesh mobile number.";
        $hasError=1;
    }
    if (strlen($address)<5) {
        $addressError="Enter your complete address.";
        $hasError=1;
    }
    if (empty($specialization) || strlen($specialization)>150 || empty($workplace) || strlen($workplace)>150
        || empty($chamber) || !in_array($consultation,["In-person","Online","Both"],true)
        || filter_var($experience,FILTER_VALIDATE_INT)===false || $experience<0 || $experience>100) {
        $detailError="Check the required details and available options.";
        $hasError=1;
    }
    if (empty($hasError)) {
        $mydb->updateDoctorByID($conobj,"doctor",$fullname, $phone, $address, $specialization, $experience, $workplace, $chamber, $consultation,$userid);
        saved($mydb,$conobj,"profile.php","Profile saved.");
    }
}
$mydb->closeConn($conobj);
?>
