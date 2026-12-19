<?php
include_once __DIR__ . "/start_control.php";
if (!isset($requiredRole) || !isset($_SESSION["userid"]) || $accountRole!=$requiredRole) {
    header("Location: ../../Login/View/login.php");
    exit();
}
$mydb = new mydb();
$conobj = $mydb->openConn();
$result = $mydb->getUserByID($conobj,"account",$userid);
$user = $result->fetch_assoc();
$allowed = $user && $user["role"]==$requiredRole;
if (!$allowed || $user["status"]!="Approved") {
    $mydb->closeConn($conobj);
    session_destroy();
    header("Location: ../../Login/View/login.php");
    exit();
}
?>
