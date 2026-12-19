<?php
include_once __DIR__ . "/../../model/db.php";
date_default_timezone_set("Asia/Dhaka");
if (PHP_SAPI=="cli") {
    exit();
}
session_name("DengueCare");
session_start(["cookie_httponly"=>true, "cookie_samesite"=>"Lax", "use_strict_mode"=>true]);
if (!isset($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(24));
}
$token = $_SESSION["token"];
$today = date("Y-m-d");
$message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);
$userid = $_SESSION["userid"] ?? 0;
$accountRole = $_SESSION["role"] ?? "";
$id = 0;

function invalidRequest($message)
{
    if (defined("JSON_SEARCH")) {
        header("Content-Type: application/json");
        echo json_encode(["error"=>$message, "rows"=>[]]);
    } else {
        http_response_code(400);
        echo htmlspecialchars($message);
    }
    exit();
}

foreach ([$_POST, $_GET] as $fields) {
    foreach ($fields as $field) {
        if (!is_string($field) || strlen($field)>5000 || strpos($field, chr(0))!==false || !preg_match("//u",$field)) {
            invalidRequest("Invalid input. Please check your form.");
        }
    }
}
if ($_SERVER["REQUEST_METHOD"]=="POST" && !hash_equals($token, $_POST["token"] ?? "")) {
    invalidRequest("Your form expired. Reload the page and try again.");
}
if (isset($_POST["id"]) || isset($_GET["id"])) {
    $id = filter_var($_POST["id"] ?? $_GET["id"], FILTER_VALIDATE_INT);
    if (!$id || $id<1) {
        invalidRequest("Invalid record number.");
    }
}

function validDate($date)
{
    return preg_match("/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D",$date)
        && checkdate(substr($date,5,2),substr($date,8,2),substr($date,0,4));
}

function saved($mydb, $conobj, $location, $message)
{
    $mydb->closeConn($conobj);
    $_SESSION["message"]=$message;
    header("Location: ".$location);
    exit();
}

set_exception_handler(function ($error) {
    error_log("DengueCare error ".$error->getCode()." in ".basename($error->getFile())." line ".$error->getLine());
    invalidRequest("Service unavailable. Check the database connection and SQL import.");
});
?>
