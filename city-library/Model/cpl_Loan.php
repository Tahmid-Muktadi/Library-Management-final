<?php
include_once __DIR__ . "/cpl_db.php";

// Numbers look like L-301, L-302
function loanNo($id) {
    return "L-" . (300 + $id);
}

// Marks the token as used and makes the loan together. False = token already used.
function createLoan($conn, $application_id, $collected, $due) {
    mysqli_begin_transaction($conn);

    $stmt = runQuery($conn, "UPDATE cpl_applications SET used = 1 WHERE id = ? AND used = 0", [$application_id]);
    if (mysqli_stmt_affected_rows($stmt) === 0) {
        mysqli_rollback($conn);
        return false;
    }

    $sql = "INSERT INTO cpl_loans (application_id, collected, due) VALUES (?, ?, ?)";
    runQuery($conn, $sql, [$application_id, $collected, $due]);

    mysqli_commit($conn);
    return true;
}

function getAllLoans($conn) {
    $sql = "SELECT cpl_loans.*, cpl_applications.token, cpl_applications.title, cpl_members.fullname, cpl_members.member_id
            FROM cpl_loans
            JOIN cpl_applications ON cpl_loans.application_id = cpl_applications.id
            JOIN cpl_members ON cpl_applications.user_id = cpl_members.id
            ORDER BY cpl_loans.id";
    return fetchAll($conn, $sql);
}

function getLoansByUser($conn, $user_id) {
    $sql = "SELECT cpl_loans.*, cpl_applications.title
            FROM cpl_loans
            JOIN cpl_applications ON cpl_loans.application_id = cpl_applications.id
            WHERE cpl_applications.user_id = ?
            ORDER BY cpl_loans.id";
    return fetchAll($conn, $sql, [$user_id]);
}

function returnLoan($conn, $id, $today) {
    $sql = "UPDATE cpl_loans SET status = 'Returned', returned_on = ? WHERE id = ? AND status = 'On loan'";
    $stmt = runQuery($conn, $sql, [$today, $id]);
    return mysqli_stmt_affected_rows($stmt) > 0;
}
?>
