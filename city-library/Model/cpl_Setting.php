<?php
include_once __DIR__ . "/cpl_db.php";

// Today is the real date, unless the staff set a working date.
function getToday($conn) {
    $row = fetchOne($conn, "SELECT value FROM cpl_settings WHERE name = 'work_date'");
    return $row ? $row["value"] : date("Y-m-d");
}

function setWorkDate($conn, $date) {
    runQuery($conn, "REPLACE INTO cpl_settings (name, value) VALUES ('work_date', ?)", [$date]);
}

function clearWorkDate($conn) {
    runQuery($conn, "DELETE FROM cpl_settings WHERE name = 'work_date'");
}

function addDays($date, $days) {
    return date("Y-m-d", strtotime("$date +$days days"));
}

function daysBetween($from, $to) {
    return (int) date_diff(date_create($from), date_create($to))->format("%r%a");
}

// "2026-10-26" becomes "Oct 26 2026"
function prettyDate($date) {
    return date("M d Y", strtotime($date));
}
?>
