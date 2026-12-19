<?php
$requiredRole = "doctor";
include __DIR__ . "/../common/session_control.php";
include_once __DIR__ . "/../common/availability_control.php";
if (isset($_POST["delete"])) {
    if ($mydb->deleteAvailability($conobj,"doctor_availability",$id,$userid,$today)) {
        saved($mydb,$conobj,"availability.php","Availability removed.");
    }
    $message="Cannot remove this entry. Check for pending requests or scheduled visits.";
} elseif (isset($_POST["save"])) {
    $days = trim($_POST["days"] ?? "");
    $hours = trim($_POST["hours"] ?? "");
    if (!validAvailability($days,$hours)) {
        $message="Use full weekday names and a time range such as 09:00-13:00.";
    } else {
        try {
            if ($id) {
                $changed=$mydb->updateAvailability($conobj,"doctor_availability",$days,$hours,$id,$userid,$today);
            } else {
                $changed=$mydb->insertAvailability($conobj,"doctor_availability",$userid,$days,$hours);
            }
            if ($changed) {
                saved($mydb,$conobj,"availability.php","Consultation hours saved.");
            }
            $message="No change. Pending requests and upcoming visits lock their consultation hours.";
        } catch (mysqli_sql_exception $error) {
            $message="Could not save this entry. Check for duplicate hours.";
        }
    }
}
$result=$mydb->getAvailability($conobj,"doctor_availability",$userid);
$mydb->closeConn($conobj);
?>
