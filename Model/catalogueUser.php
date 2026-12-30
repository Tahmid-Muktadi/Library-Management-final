<?php
require_once __DIR__ . "/catalogueDatabase.php";

function registerUser($name, $email, $hash) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO catalogue_users (name, email, password_hash) VALUES (?, ?, ?)"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("sss", $name, $email, $hash);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function findUser($sql, $value) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $value);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $account = $result->fetch_assoc();
    $stmt->close();
    return $account;
}

function findUserByEmail($email) {
    return findUser("SELECT id, name, password_hash FROM catalogue_users WHERE email = ?", $email);
}

function findUserByToken($tokenHash) {
    return findUser("SELECT id, name FROM catalogue_users WHERE remember_token = ?", $tokenHash);
}

function saveRememberToken($id, $tokenHash) {
    global $conn;
    $stmt = $conn->prepare("UPDATE catalogue_users SET remember_token = ? WHERE id = ?");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("si", $tokenHash, $id);
    if (!$stmt->execute()) { databaseError(); }
    $stmt->close();
}
