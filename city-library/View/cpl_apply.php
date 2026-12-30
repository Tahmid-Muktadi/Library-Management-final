<?php
include_once __DIR__ . "/../Controller/cpl_session.php";
requireMember();
$member = getMemberById($conn, $_SESSION["user_id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for a Book</title>
    <link rel="stylesheet" href="../css/cpl_apply.css">
</head>
<body>

<h1>Apply for a Book</h1>
<ul class="nav">
    <li><a href="cpl_member_home.php">Home</a></li>
    <li><a href="cpl_apply.php" aria-current="page">Apply for a Book</a></li>
    <li><a href="cpl_collect.php">Collect with Token</a></li>
    <li><a href="cpl_notices.php">My Notices</a></li>
    <li><a href="../Controller/cpl_LogoutController.php">Logout</a></li>
</ul>
<hr>

<p>Member: <?php echo e($member["fullname"] . " (" . $member["member_id"] . ") " . $member["email"]); ?></p>

<form id="applyForm" action="../Controller/cpl_ApplyController.php" method="POST">
    <?php echo csrfField(); ?>
    <fieldset>
        <legend>Book Wanted</legend>
        <p><label for="title">Book title</label><br>
        <input type="text" name="title" id="title" maxlength="150"></p>
        <p><label for="book_code">Book code</label><br>
        <input type="text" name="book_code" id="book_code" maxlength="30"></p>
    </fieldset>
    <button type="submit">Send Application</button>
    <button type="reset">Clear</button>
</form>

<?php showMessage(); ?>

<script src="../js/cpl_apply.js"></script>
</body>
</html>
