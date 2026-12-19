<?php
define("JSON_SEARCH",true);
header("Content-Type: application/json; charset=utf-8");
include __DIR__ . "/reports_control.php";
$rows = [];
while ($row=$result->fetch_assoc()) {
    $rows[]=$row;
}
echo json_encode(["rows"=>$rows,"patient"=>$accountRole=="patient","error"=>""]);
?>
