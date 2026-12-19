<?php
include_once __DIR__ . "/../common/start_control.php";
$district=trim($_GET["district"] ?? "");
$area=trim($_GET["area"] ?? "");
$date=trim($_GET["date"] ?? "");
if ($date!="" && !validDate($date)) {
    if (defined("JSON_SEARCH")) {
        invalidRequest("Invalid report date.");
    }
    $message="Choose a valid report date.";
    $date="";
}
$mydb = new mydb();
$conobj = $mydb->openConn();
$result=$mydb->searchReports($conobj,"dengue_report",$district,$area,$date);
$mydb->closeConn($conobj);
?>
