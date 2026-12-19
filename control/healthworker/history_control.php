<?php
$requiredRole = "healthworker";
include __DIR__ . "/../common/session_control.php";
if (isset($_POST["delete"])) {
    if ($mydb->deleteReport($conobj,"dengue_report",$id,$userid)) {
        saved($mydb,$conobj,"history.php","Report removed.");
    }
    $message="Only your unpublished reports can be removed.";
}
$key=trim($_GET["key"] ?? "");
$date=trim($_GET["date"] ?? "");
if ($date!="" && !validDate($date)) {
    $message="Enter a valid date.";
    $date="";
}
$result=$mydb->getWorkerReports($conobj,"dengue_report",$userid,$key,$date);
$mydb->closeConn($conobj);
?>
