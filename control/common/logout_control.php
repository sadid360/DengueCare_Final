<?php
include "start_control.php";
if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $_SESSION = [];
    session_destroy();
    setcookie(session_name(),"",time()-3600,"/");
}
header("Location: ../../Login/View/login.php");
exit();
?>
