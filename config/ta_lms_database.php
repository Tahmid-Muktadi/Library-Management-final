<?php
require_once __DIR__ . '/ta_lms_config.php';
function ta_lms_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host=' . TA_LMS_DB_HOST . ';dbname=' . TA_LMS_DB_NAME . ';charset=utf8mb4', TA_LMS_DB_USER, TA_LMS_DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
