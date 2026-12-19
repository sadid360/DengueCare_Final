<?php
function validAvailability($days, $hours)
{
    $week = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
    foreach (explode(",", $days) as $day) {
        if (!in_array(ucfirst(strtolower(trim($day))), $week, true)) {
            return false;
        }
    }
    if (strlen($days)>100 || !preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]-([01][0-9]|2[0-3]):[0-5][0-9]$/D",$hours)) {
        return false;
    }
    return substr($hours,0,5)<substr($hours,6,5);
}
?>
