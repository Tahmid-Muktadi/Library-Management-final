<?php
include_once __DIR__ . "/cpl_session.php";
include_once __DIR__ . "/cpl_validation.php";

checkPost("../View/cpl_signup.php");

$fullname = post("fullname");
$member_id = post("member_id");
$email = post("email");
$password = $_POST["password"] ?? "";
$confirm = $_POST["confirm_password"] ?? "";

$error = validateSignup($fullname, $member_id, $email, $password, $confirm);

if ($error === "" && getMemberByEmail($conn, $email)) {
    $error = "This email is already registered.";
}
if ($error === "" && getMemberByMemberId($conn, $member_id)) {
    $error = "This member ID is already registered.";
}

if ($error !== "") {
    redirectWith("../View/cpl_signup.php", "error", $error);
}

createMember($conn, $fullname, $member_id, $email, $password);
redirectWith("../View/cpl_login.php", "ok", "Signup successful. Please sign in.");
?>
