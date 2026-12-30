<?php
include_once __DIR__ . "/../Controller/cpl_session.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Signup</title>
    <link rel="stylesheet" href="../css/cpl_signup.css">
</head>
<body class="login">

<h1>Member Signup</h1>
<p><a href="cpl_home.php">Main Page</a></p>
<hr>

<form id="signupForm" action="../Controller/cpl_SignupController.php" method="POST">
    <?php echo csrfField(); ?>
    <fieldset>
        <legend>Create Account</legend>
        <p><label for="fullname">Full name</label><br>
        <input type="text" name="fullname" id="fullname" maxlength="80"></p>
        <p><label for="member_id">Member ID</label><br>
        <input type="text" name="member_id" id="member_id" maxlength="20"></p>
        <p><label for="email">Email</label><br>
        <input type="text" name="email" id="email" maxlength="100"></p>
        <p><label for="password">Password (at least 8 characters)</label><br>
        <input type="password" name="password" id="password" autocomplete="new-password"></p>
        <p><label for="confirm_password">Confirm password</label><br>
        <input type="password" name="confirm_password" id="confirm_password" autocomplete="new-password"></p>
        <button type="submit">Sign Up</button>
    </fieldset>
</form>

<?php showMessage(); ?>
<p>Already have an account? <a href="cpl_login.php">Sign In</a></p>

<script src="../js/cpl_signup.js"></script>
</body>
</html>
