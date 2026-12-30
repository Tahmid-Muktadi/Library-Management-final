<?php
include_once __DIR__ . "/../Controller/cpl_session.php";
requireMember();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Area</title>
    <link rel="stylesheet" href="../css/cpl_member_home.css">
</head>
<body>

<h1>Member Area</h1>
<ul class="nav">
    <li><a href="cpl_member_home.php" aria-current="page">Home</a></li>
    <li><a href="cpl_apply.php">Apply for a Book</a></li>
    <li><a href="cpl_collect.php">Collect with Token</a></li>
    <li><a href="cpl_notices.php">My Notices</a></li>
    <li><a href="../Controller/cpl_LogoutController.php">Logout</a></li>
</ul>
<hr>

<h2>Welcome, <?php echo e($_SESSION["user_name"]); ?></h2>
<ol>
    <li>Send an application for the book you want.</li>
    <li>The librarian approves it and gives you a token.</li>
    <li>Show the token at the library desk to collect the book.</li>
    <li>The token is valid for 7 days.</li>
    <li>You get a notice one day before the return date.</li>
    <li>Give the book back to the librarian.</li>
</ol>

<p><a href="cpl_apply.php">Start an application</a></p>

</body>
</html>
