<?php
include_once __DIR__ . "/cpl_session.php";

session_unset();
session_destroy();
header("Location: ../View/cpl_stafflogin.php");
exit();
?>
