<?php
include_once __DIR__ . "/../Controller/cpl_session.php";
requireMember();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Notices</title>
    <link rel="stylesheet" href="../css/cpl_notices.css">
</head>
<body>

<h1>My Notices</h1>
<ul class="nav">
    <li><a href="cpl_member_home.php">Home</a></li>
    <li><a href="cpl_apply.php">Apply for a Book</a></li>
    <li><a href="cpl_collect.php">Collect with Token</a></li>
    <li><a href="cpl_notices.php" aria-current="page">My Notices</a></li>
    <li><a href="../Controller/cpl_LogoutController.php">Logout</a></li>
</ul>
<hr>

<form id="noticeForm">
    <button type="submit">Refresh Notices</button>
</form>

<p id="msg" role="status"></p>
<div id="results"></div>

<script src="../js/cpl_notices.js"></script>
</body>
</html>
