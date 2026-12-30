<?php
include_once __DIR__ . "/cpl_session.php";
include_once __DIR__ . "/cpl_validation.php";
include_once __DIR__ . "/../Model/cpl_Application.php";
include_once __DIR__ . "/../Model/cpl_Loan.php";

requireMember();
checkPost("../View/cpl_collect.php");

$token = strtoupper(post("token"));
$today = getToday($conn);
$app = null;

$error = validateToken($token);

if ($error === "") {
    $app = getApplicationByToken($conn, $token);

    if (!$app || $app["user_id"] != $_SESSION["user_id"]) {
        $error = "This token does not belong to your account.";
    } elseif ($app["used"]) {
        $error = "This token has already been used.";
    } elseif ($today > $app["valid_until"]) {
        $error = "This token expired on " . prettyDate($app["valid_until"]) . ". Please apply again.";
    }
}

if ($error !== "") {
    redirectWith("../View/cpl_collect.php", "error", $error);
}

$due = addDays($today, 7);

if (!createLoan($conn, $app["id"], $today, $due)) {
    redirectWith("../View/cpl_collect.php", "error", "This token has already been used.");
}

redirectWith("../View/cpl_collect.php", "ok", "Collected \"" . $app["title"] . "\". Please return it by " . prettyDate($due) . ".");
?>
