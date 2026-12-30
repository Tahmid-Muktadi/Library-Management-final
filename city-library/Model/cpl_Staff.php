<?php
include_once __DIR__ . "/cpl_db.php";

function getStaffByUsername($conn, $username) {
    return fetchOne($conn, "SELECT * FROM cpl_staff WHERE username = ?", [$username]);
}
?>
