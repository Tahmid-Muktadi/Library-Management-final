<?php
$host = "localhost";
$user = "root";
$password = "";
$dbName = "city_library_mvc";

date_default_timezone_set("Asia/Dhaka");

// Connect to MySQL
$conn = mysqli_connect($host, $user, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbName");

// Select the database
mysqli_select_db($conn, $dbName);
mysqli_set_charset($conn, "utf8mb4");


//CREATE cpl_members TABLE

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS cpl_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(80) NOT NULL,
    member_id VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(64) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");


//CREATE cpl_staff TABLE

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS cpl_staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)");


//CREATE cpl_applications TABLE

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS cpl_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    book_code VARCHAR(30) NOT NULL,
    applied DATE NOT NULL,
    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    token VARCHAR(8) DEFAULT NULL UNIQUE,
    valid_until DATE DEFAULT NULL,
    used TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES cpl_members(id)
)");


//CREATE cpl_loans TABLE

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS cpl_loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL UNIQUE,
    collected DATE NOT NULL,
    due DATE NOT NULL,
    status ENUM('On loan','Returned') NOT NULL DEFAULT 'On loan',
    returned_on DATE DEFAULT NULL,
    FOREIGN KEY (application_id) REFERENCES cpl_applications(id)
)");


//CREATE cpl_settings TABLE

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS cpl_settings (
    name VARCHAR(30) PRIMARY KEY,
    value VARCHAR(30) NOT NULL
)");


//INSERT default staff account (admin / admin123)

$staffCheck = mysqli_query($conn, "SELECT id FROM cpl_staff WHERE username = 'admin'");
if (mysqli_num_rows($staffCheck) === 0) {
    $hash = password_hash("admin123", PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT IGNORE INTO cpl_staff (username, password) VALUES ('admin', '$hash')");
}


// Run a query safely. The ? marks are filled by $values (stops SQL injection).
function runQuery($conn, $sql, $values = []) {
    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($values)) {
        $types = str_repeat("s", count($values));
        mysqli_stmt_bind_param($stmt, $types, ...$values);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// All rows of a SELECT
function fetchAll($conn, $sql, $values = []) {
    $result = mysqli_stmt_get_result(runQuery($conn, $sql, $values));
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// First row of a SELECT, or null
function fetchOne($conn, $sql, $values = []) {
    $result = mysqli_stmt_get_result(runQuery($conn, $sql, $values));
    return mysqli_fetch_assoc($result);
}
?>
