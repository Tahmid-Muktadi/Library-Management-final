<?php
require_once __DIR__ . "/../catalogueAuth.php";
postOnly();
require_once __DIR__ . "/../Model/catalogueUser.php";

$userName = textInput($_POST, "UserName");
$userEmail = textInput($_POST, "UserEmail");
$userPassword = $_POST["UserPassword"] ?? "";
$confirmPassword = $_POST["ConfirmPassword"] ?? "";
$errors = [];

if (!preg_match("/^[\\p{L} .'-]{2,60}$/u", $userName)) {
    $errors["UserName"] = "Name must be 2-60 letters.";
}
if (strlen($userEmail) > 100 || !filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
    $errors["UserEmail"] = "Enter a valid email address.";
}
if (!is_string($userPassword) || strlen($userPassword) < 8 ||
    strlen($userPassword) > 72 || strpos($userPassword, "\0") !== false ||
    !preg_match("/[A-Za-z]/", $userPassword) || !preg_match("/[0-9]/", $userPassword)) {
    $errors["UserPassword"] = "Password needs 8-72 characters with a letter and a number.";
}
if ($userPassword !== $confirmPassword) {
    $errors["ConfirmPassword"] = "Passwords do not match.";
}
if (!isset($errors["UserEmail"]) && findUserByEmail($userEmail)) {
    $errors["UserEmail"] = "This email is already registered.";
}

if (empty($errors)) {
    $hash = password_hash($userPassword, PASSWORD_DEFAULT);
    if (registerUser($userName, $userEmail, $hash)) {
        $_SESSION["LoginMessage"] = "Account created. Please log in.";
        header("Location: ../View/catalogueLogin.php");
        exit;
    }
    $errors["Form"] = "Could not save. Please try again.";
}
require __DIR__ . "/../View/catalogueRegister.php";
