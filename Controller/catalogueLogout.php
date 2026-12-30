<?php
require_once __DIR__ . "/../catalogueAuth.php";
postOnly();
require_once __DIR__ . "/../Model/catalogueUser.php";
if (isset($_SESSION["LoggedInId"])) {
    saveRememberToken($_SESSION["LoggedInId"], null);
}
setRememberCookie("", time() - 3600);
session_unset();
setcookie(session_name(), "", time() - 3600, "/LibraryManagement/");
session_destroy();
header("Location: ../View/catalogueBooks.php");
exit;
