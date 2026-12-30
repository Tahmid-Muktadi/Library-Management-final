<?php
// Run once from terminal: php database/ta_lms_seed_admin.php
require_once __DIR__.'/../config/ta_lms_database.php';
$name='Library Admin';$email='admin@library.local';$password='Admin@123';
$s=ta_lms_db()->prepare('INSERT INTO ta_lms_users(name,email,password_hash,role) VALUES(?,?,?,"admin") ON DUPLICATE KEY UPDATE role="admin"');$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
echo "Admin ready: $email / $password\nChange this password after first login.\n";
