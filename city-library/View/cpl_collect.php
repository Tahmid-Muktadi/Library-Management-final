<?php
include_once __DIR__ . "/../Controller/cpl_session.php";
requireMember();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collect with Token</title>
    <link rel="stylesheet" href="../css/cpl_collect.css">
</head>
<body>

<h1>Collect with Token</h1>
<ul class="nav">
    <li><a href="cpl_member_home.php">Home</a></li>
    <li><a href="cpl_apply.php">Apply for a Book</a></li>
    <li><a href="cpl_collect.php" aria-current="page">Collect with Token</a></li>
    <li><a href="cpl_notices.php">My Notices</a></li>
    <li><a href="../Controller/cpl_LogoutController.php">Logout</a></li>
</ul>
<hr>

<form id="collectForm" action="../Controller/cpl_CollectController.php" method="POST">
    <?php echo csrfField(); ?>
    <fieldset>
        <legend>Token Check</legend>
        <p><label for="token">Token</label><br>
        <input type="text" name="token" id="token" placeholder="TKN-0000" autocomplete="off"></p>
        <button type="submit">Collect Book</button>
    </fieldset>
</form>

<?php showMessage(); ?>
<p><small>A token works once and stops working 7 days after it was issued.</small></p>

<script src="../js/cpl_collect.js"></script>
</body>
</html>
