<?php
require_once __DIR__ . "/../auth.php";
postOnly();
session_unset();
session_destroy();
go("login.php");
