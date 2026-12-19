<?php
$requiredRole = "healthworker";
include __DIR__ . "/../common/session_control.php";
$profile = $mydb->getHealthworkerByID($conobj,"healthworker",$userid)->fetch_assoc();
$hasError=$nameError=$phoneError=$addressError=$detailError="";
$fullname = $profile["fullname"];
$phone = $profile["phone"];
$address = $profile["address"];
$education = $profile["education"];
$experience = $profile["experience"];
if (isset($_POST["update"])) {
    $fullname = trim($_POST["fullname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $education = trim($_POST["education"] ?? "");
    $experience = trim($_POST["experience"] ?? "");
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
    if (empty($education) || strlen($education)>150 || !validNumber($experience,50)) {
        $detailError="Check the required details and available options.";
        $hasError=1;
    }
    if (empty($hasError)) {
        $mydb->updateHealthworkerByID($conobj,"healthworker",$fullname, $phone, $address, $education, $experience,$userid);
        saved($mydb,$conobj,"profile.php","Profile saved.");
    }
}
$mydb->closeConn($conobj);
?>
