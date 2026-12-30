<?php
include_once __DIR__ . "/../Controller/cpl_session.php";

if (isset($_SESSION["user_id"])) {
    header("Location: cpl_member_home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login</title>
    <link rel="stylesheet" href="../css/cpl_login.css">
</head>
<body class="login">

<h1>Member Login</h1>
<p><a href="cpl_home.php">Main Page</a></p>
<hr>

<form id="loginForm" action="../Controller/cpl_LoginController.php" method="POST">
    <?php echo csrfField(); ?>
    <fieldset>
        <legend>Sign In</legend>
        <p><label for="email">Email</label><br>
        <input type="text" name="email" id="email" autocomplete="username"></p>
        <p><label for="password">Password</label><br>
        <input type="password" name="password" id="password" autocomplete="current-password"></p>
        <p><label><input type="checkbox" name="remember" value="1"> Remember me for 7 days</label></p>
        <button type="submit">Sign In</button>
    </fieldset>
</form>

<?php showMessage(); ?>
<p>No account? <a href="cpl_signup.php">Sign Up</a></p>

<script src="../js/cpl_login.js"></script>
</body>
</html>
