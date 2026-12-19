<?php
$requiredRole = "doctor";
include __DIR__ . "/../common/session_control.php";
$pending=$mydb->getRequests($conobj,"appointment",$userid);
$schedule=$mydb->getSchedule($conobj,"appointment",$userid,$today);
$availability=$mydb->getAvailability($conobj,"doctor_availability",$userid);
$mydb->closeConn($conobj);
?>
