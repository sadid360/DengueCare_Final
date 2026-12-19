<?php
$requiredRole = "doctor";
include __DIR__ . "/../common/session_control.php";
if (isset($_POST["decision"])) {
    $status = $_POST["decision"];
    if (in_array($status,["Accepted","Rejected"],true)
        && $mydb->decideAppointment($conobj,"appointment",$status,$id,$userid,$today)) {
        saved($mydb,$conobj,"appointment.php","Decision saved.");
    }
    $message="Only your pending requests can be decided. Past dates cannot be accepted.";
}
$requests=$mydb->getRequests($conobj,"appointment",$userid);
$schedule=$mydb->getSchedule($conobj,"appointment",$userid,$today);
$history=$mydb->getHistory($conobj,"appointment",$userid,$today);
$mydb->closeConn($conobj);
?>
