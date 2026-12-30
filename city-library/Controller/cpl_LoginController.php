<?php
include_once __DIR__ . "/cpl_session.php";

checkPost("../View/cpl_login.php");

$email = post("email");
$password = $_POST["password"] ?? "";

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
    redirectWith("../View/cpl_login.php", "error", "Enter your email and password.");
}

$member = getMemberByEmail($conn, $email);

if (!$member || !password_verify($password, $member["password"])) {
    redirectWith("../View/cpl_login.php", "error", "Wrong email or password.");
}

session_regenerate_id(true);
unset($_SESSION["staff_user"]);
$_SESSION["user_id"] = $member["id"];
$_SESSION["user_name"] = $member["fullname"];

// Cookie: keep the member signed in for 7 days
if (isset($_POST["remember"])) {
    $token = bin2hex(random_bytes(32));
    saveRememberToken($conn, $member["id"], hash("sha256", $token));
    setcookie("remember_me", $member["id"] . ":" . $token, [
        "expires" => time() + 7 * 24 * 60 * 60,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}

header("Location: ../View/cpl_member_home.php");
exit();
?>
