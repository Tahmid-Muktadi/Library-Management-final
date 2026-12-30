<?php
require_once __DIR__ . "/catalogueUser.php";

function authenticateUser($email, $password) {
    $account = findUserByEmail($email);
    if ($account && password_verify($password, $account["password_hash"])) {
        return $account;
    }
    return null;
}
