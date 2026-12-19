<?php
include_once __DIR__ . "/common/start_control.php";

$usernameError=$passwordError=$roleError=$hasError="";

$username=$password=$role="";

if (isset($_COOKIE["dc_login"]) && is_string($_COOKIE["dc_login"])) {
    $username = substr($_COOKIE["dc_login"],0,254);
}

if (isset($_POST["submit"])) {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = trim($_POST["role"] ?? "");

    if (empty($username)) {
        $usernameError = "Username or Email is required.";
        $hasError=1;
    } elseif (str_contains($username, "@") && (!filter_var($username, FILTER_VALIDATE_EMAIL) || !preg_match("/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/", $username))) {
        $usernameError = "Enter a valid email address.";
        $hasError=1;
    }

    if (empty($password) && $password !== "0") {
        $passwordError = "Password is required.";
        $hasError=1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError=1;
    }

    if (empty($role)) {
        $roleError = "Please select your account type.";
        $hasError=1;
    } elseif (!in_array($role, ["Patient / User", "Doctor", "Health Worker"], true)) {
        $roleError = "Invalid account type.";
        $hasError=1;
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $result = $mydb->getLogin($conobj,"account",$username);
        $row = $result->fetch_assoc();
        $mydb->closeConn($conobj);
        $roles = ["Patient / User"=>"patient", "Doctor"=>"doctor", "Health Worker"=>"healthworker"];
        $loginRole = $roles[$role];
        $allowed = $row && $row["role"]==$loginRole;
        if (!$allowed || strlen($password)>72 || !password_verify($password,$row["password"])) {
            $message = "Check your login details and account type.";
        } elseif ($row["status"]!="Approved") {
            $message = "Account status is ".$row["status"].". This account is not active.";
        } else {
            session_regenerate_id(true);
            $_SESSION["userid"]=$row["id"];
            $_SESSION["email"]=$row["email"] ?? $row["username"];
            $_SESSION["username"]=$row["username"];
            $_SESSION["role"]=$loginRole;
            unset($_SESSION["token"]);
            if (isset($_POST["remember"])) {
                setcookie("dc_login",$username,time()+604800,"/","",isset($_SERVER["HTTPS"]),true);
            } else {
                setcookie("dc_login","",time()-3600,"/");
            }
            header("Location: ../../view/".$loginRole."/dashboard.php");
            exit();
        }
    } else {
        $message="Please correct the errors shown above.";
    }
}
?>
