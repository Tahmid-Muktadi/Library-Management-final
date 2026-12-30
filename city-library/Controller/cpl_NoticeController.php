<?php
// API for My Notices. js/cpl_notices.js calls this with AJAX and gets JSON back.
include_once __DIR__ . "/cpl_session.php";
include_once __DIR__ . "/../Model/cpl_Application.php";
include_once __DIR__ . "/../Model/cpl_Loan.php";

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Please sign in again."]);
    exit();
}

$today = getToday($conn);
$applications = [];
$loans = [];

foreach (getApplicationsByUser($conn, $_SESSION["user_id"]) as $app) {
    $text = applicationNo($app["id"]) . " - " . $app["title"] . ": " . $app["status"];

    if ($app["status"] === "Approved" && !$app["used"]) {
        $word = $today > $app["valid_until"] ? " expired on " : " is valid until ";
        $text .= ". Token " . $app["token"] . $word . prettyDate($app["valid_until"]) . ".";
    }
    if ($app["used"]) {
        $text .= " (collected)";
    }
    $applications[] = $text;
}

foreach (getLoansByUser($conn, $_SESSION["user_id"]) as $loan) {
    $daysLeft = daysBetween($today, $loan["due"]);

    if ($loan["status"] === "Returned") {
        $text = "Returned on " . prettyDate($loan["returned_on"]) . ". Thank you.";
    } elseif ($daysLeft < 0) {
        $text = "OVERDUE. It was due on " . prettyDate($loan["due"]) . ".";
    } elseif ($daysLeft === 0) {
        $text = "Due today. Please return it now.";
    } elseif (daysBetween($loan["collected"], $today) >= 6) {
        $text = "Please return this book tomorrow (" . prettyDate($loan["due"]) . ").";
    } else {
        $text = "Due on " . prettyDate($loan["due"]) . " ($daysLeft days left).";
    }
    $loans[] = $loan["title"] . ": " . $text;
}

echo json_encode(["applications" => $applications, "loans" => $loans]);
?>
