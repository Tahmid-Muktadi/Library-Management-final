<?php
include_once __DIR__ . "/cpl_session.php";
include_once __DIR__ . "/../Model/cpl_Staff.php";

checkPost("../View/cpl_stafflogin.php");

$username = post("username");
$password = $_POST["password"] ?? "";

if ($username === "" || $password === "") {
    redirectWith("../View/cpl_stafflogin.php", "error", "Enter username and password.");
}

$staff = getStaffByUsername($conn, $username);

if (!$staff || !password_verify($password, $staff["password"])) {
    redirectWith("../View/cpl_stafflogin.php", "error", "Wrong username or password.");
}

session_regenerate_id(true);
unset($_SESSION["user_id"], $_SESSION["user_name"]);
setcookie("remember_me", "", ["expires" => time() - 3600, "path" => "/"]);
$_SESSION["staff_user"] = $staff["username"];

header("Location: ../View/cpl_staff_home.php");
exit();
?>
