<?php
include_once __DIR__ . "/cpl_db.php";

function getMemberByEmail($conn, $email) {
    return fetchOne($conn, "SELECT * FROM cpl_members WHERE email = ?", [$email]);
}

function getMemberById($conn, $id) {
    return fetchOne($conn, "SELECT * FROM cpl_members WHERE id = ?", [$id]);
}

function getMemberByMemberId($conn, $member_id) {
    return fetchOne($conn, "SELECT * FROM cpl_members WHERE member_id = ?", [$member_id]);
}

function createMember($conn, $fullname, $member_id, $email, $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO cpl_members (fullname, member_id, email, password) VALUES (?, ?, ?, ?)";
    return runQuery($conn, $sql, [$fullname, $member_id, $email, $hash]);
}

// Used by "Remember me". Only the hash of the token is saved.
function saveRememberToken($conn, $id, $token_hash) {
    runQuery($conn, "UPDATE cpl_members SET remember_token = ? WHERE id = ?", [$token_hash, $id]);
}
?>
