<?php
include_once __DIR__ . "/cpl_db.php";
include_once __DIR__ . "/cpl_Setting.php";

// Numbers look like A-101, A-102
function applicationNo($id) {
    return "A-" . (100 + $id);
}

function createApplication($conn, $user_id, $title, $book_code, $today) {
    $sql = "INSERT INTO cpl_applications (user_id, title, book_code, applied) VALUES (?, ?, ?, ?)";
    $stmt = runQuery($conn, $sql, [$user_id, $title, $book_code, $today]);
    return mysqli_stmt_insert_id($stmt);
}

// True if this member already has an open request for this book
function hasOpenApplication($conn, $user_id, $book_code) {
    $sql = "SELECT id FROM cpl_applications
            WHERE user_id = ? AND book_code = ?
            AND (status = 'Pending' OR (status = 'Approved' AND used = 0))";
    return fetchOne($conn, $sql, [$user_id, $book_code]) !== null;
}

function getAllApplications($conn) {
    $sql = "SELECT cpl_applications.*, cpl_members.fullname, cpl_members.member_id, cpl_members.email
            FROM cpl_applications
            JOIN cpl_members ON cpl_applications.user_id = cpl_members.id
            ORDER BY cpl_applications.id";
    return fetchAll($conn, $sql);
}

function getApplicationsByUser($conn, $user_id) {
    return fetchAll($conn, "SELECT * FROM cpl_applications WHERE user_id = ? ORDER BY id", [$user_id]);
}

function getApplicationByToken($conn, $token) {
    return fetchOne($conn, "SELECT * FROM cpl_applications WHERE token = ?", [$token]);
}

// Gives a new token. Returns "" if the application is not waiting.
function approveApplication($conn, $id, $valid_until) {
    do {
        $token = "TKN-" . random_int(1000, 9999);
    } while (getApplicationByToken($conn, $token));

    $sql = "UPDATE cpl_applications SET status = 'Approved', token = ?, valid_until = ?
            WHERE id = ? AND status = 'Pending'";
    $stmt = runQuery($conn, $sql, [$token, $valid_until, $id]);
    return mysqli_stmt_affected_rows($stmt) > 0 ? $token : "";
}

function rejectApplication($conn, $id) {
    $sql = "UPDATE cpl_applications SET status = 'Rejected' WHERE id = ? AND status = 'Pending'";
    $stmt = runQuery($conn, $sql, [$id]);
    return mysqli_stmt_affected_rows($stmt) > 0;
}
?>
