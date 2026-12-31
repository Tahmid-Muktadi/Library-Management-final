<?php
$conn = new mysqli("localhost", "root", "", "manage_book_db");
if ($conn->connect_error) { die("Database connection failed."); }
$conn->set_charset("utf8mb4");

// Prepared query chalanor common function
function runQuery($sql, $types = "", ...$values) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) { die("Database error."); }
    if ($types !== "") { $stmt->bind_param($types, ...$values); }
    if (!$stmt->execute()) { die("Database error."); }
    return $stmt;
}
