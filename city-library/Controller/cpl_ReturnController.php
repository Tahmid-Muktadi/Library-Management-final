<?php
// Staff: mark a book as returned
include_once __DIR__ . "/cpl_session.php";
include_once __DIR__ . "/../Model/cpl_Loan.php";
include_once __DIR__ . "/../Model/cpl_Setting.php";

requireStaff();
checkPost("../View/cpl_returns.php");

$id = (int) post("id");

if (returnLoan($conn, $id, getToday($conn))) {
    redirectWith("../View/cpl_returns.php", "ok", "Loan " . loanNo($id) . " is marked as returned.");
}

redirectWith("../View/cpl_returns.php", "error", "Invalid request.");
?>
