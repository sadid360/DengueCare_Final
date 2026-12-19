<?php
$requiredRole = "healthworker";
include __DIR__ . "/../common/session_control.php";
$profile=$mydb->getHealthworkerByID($conobj,"healthworker",$userid)->fetch_assoc();
$date=$today;
$description=$cases=$dateError=$casesError=$descriptionError=$hasError="";
$published=false;
if ($id) {
    $row=$mydb->getReportByID($conobj,"dengue_report",$id,$userid)->fetch_assoc();
    if (!$row) {
        saved($mydb,$conobj,"history.php","Report unavailable.");
    }
    $date=$row["reportdate"];
    $cases=$row["cases"];
    $description=$row["description"];
    $published=$row["status"]=="Approved";
}
if (isset($_POST["save"]) && !$published) {
    $date=trim($_POST["date"] ?? "");
    $cases=trim($_POST["cases"] ?? "");
    $description=trim($_POST["description"] ?? "");
    if (!validDate($date) || $date>$today) {
        $dateError="Select a valid report date up to today.";
        $hasError=1;
    }
    if (!validNumber($cases,10000000)) {
        $casesError="Enter a whole number from 0 to 10000000.";
        $hasError=1;
    }
    if (empty($description)) {
        $descriptionError="Add a short public description.";
        $hasError=1;
    }
    if (empty($hasError)) {
        try {
            if ($id) {
                $changed=$mydb->updateReport($conobj,"dengue_report",$date,$cases,$description,$id,$userid);
            } else {
                $changed=$mydb->insertReport($conobj,"dengue_report",$userid,$date,$cases,$description);
            }
            if ($changed) {
                saved($mydb,$conobj,"history.php","Report sent for review.");
            }
            $message="No changes saved.";
        } catch (mysqli_sql_exception $error) {
            $message="Check for an existing report on the same date.";
        }
    }
}
$mydb->closeConn($conobj);
?>
