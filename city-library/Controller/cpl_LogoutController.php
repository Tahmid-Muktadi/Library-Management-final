<?php
include_once __DIR__ . "/cpl_session.php";

// Remove the "Remember me" cookie and token
if (isset($_SESSION["user_id"])) {
    saveRememberToken($conn, $_SESSION["user_id"], null);
}
setcookie("remember_me", "", ["expires" => time() - 3600, "path" => "/"]);

session_unset();
session_destroy();
header("Location: ../View/cpl_login.php");
exit();
?>
