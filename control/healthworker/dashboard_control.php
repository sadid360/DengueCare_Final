<?php
$requiredRole = "healthworker";
include __DIR__ . "/../common/session_control.php";
$profile=$mydb->getHealthworkerByID($conobj,"healthworker",$userid)->fetch_assoc();
$stats=$mydb->getReportSummary($conobj,"dengue_report",$userid)->fetch_assoc();
$mydb->closeConn($conobj);
?>
