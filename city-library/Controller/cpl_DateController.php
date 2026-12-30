<?php
// Staff: set a working date to test reminders
include_once __DIR__ . "/cpl_session.php";
include_once __DIR__ . "/cpl_validation.php";
include_once __DIR__ . "/../Model/cpl_Setting.php";

requireStaff();
checkPost("../View/cpl_staff_home.php");

if (isset($_POST["reset"])) {
    clearWorkDate($conn);
    redirectWith("../View/cpl_staff_home.php", "ok", "Using the real date.");
}

$date = post("work_date");

if (!validDate($date)) {
    redirectWith("../View/cpl_staff_home.php", "error", "Enter a valid date.");
}

setWorkDate($conn, $date);
redirectWith("../View/cpl_staff_home.php", "ok", "Working date is now " . prettyDate($date) . ".");
?>
