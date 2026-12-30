<?php
// Staff: approve or reject an application
include_once __DIR__ . "/cpl_session.php";
include_once __DIR__ . "/../Model/cpl_Application.php";

requireStaff();
checkPost("../View/cpl_applications.php");

$action = post("action");
$id = (int) post("id");
$no = applicationNo($id);

if ($action === "approve") {
    $until = addDays(getToday($conn), 7);
    $token = approveApplication($conn, $id, $until);

    if ($token !== "") {
        redirectWith("../View/cpl_applications.php", "ok", "Approved $no. Token $token is valid until " . prettyDate($until) . ".");
    }
} elseif ($action === "reject") {
    if (rejectApplication($conn, $id)) {
        redirectWith("../View/cpl_applications.php", "ok", "Rejected $no.");
    }
}

redirectWith("../View/cpl_applications.php", "error", "Invalid request.");
?>
