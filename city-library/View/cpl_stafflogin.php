<?php
include_once __DIR__ . "/../Controller/cpl_session.php";

if (isset($_SESSION["staff_user"])) {
    header("Location: cpl_staff_home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login</title>
    <link rel="stylesheet" href="../css/cpl_stafflogin.css">
</head>
<body class="login">

<h1>Staff Login</h1>
<p><a href="cpl_home.php">Main Page</a></p>
<hr>

<form id="staffForm" action="../Controller/cpl_StaffLoginController.php" method="POST">
    <?php echo csrfField(); ?>
    <fieldset>
        <legend>Librarian Sign In</legend>
        <p><label for="username">Username</label><br>
        <input type="text" name="username" id="username" autocomplete="username"></p>
        <p><label for="password">Password</label><br>
        <input type="password" name="password" id="password" autocomplete="current-password"></p>
        <button type="submit">Sign In</button>
    </fieldset>
</form>

<?php showMessage(); ?>
<p><small>Username: admin &nbsp; Password: admin123</small></p>

<script src="../js/cpl_stafflogin.js"></script>
</body>
</html>
