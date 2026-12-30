<?php
require_once __DIR__ . "/../catalogueAuth.php";
$loginError = $_SESSION["LoginError"] ?? "";
$loginMessage = $_SESSION["LoginMessage"] ?? "";
$userEmail = $_SESSION["LoginEmail"] ?? "";
unset($_SESSION["LoginError"], $_SESSION["LoginMessage"], $_SESSION["LoginEmail"]);
require __DIR__ . "/catalogueHeader.php";
?>
<?php if ($loginMessage !== "") { ?>
    <div class="flash"><?= e($loginMessage) ?></div>
<?php } ?>
<form class="form-box" action="../Controller/catalogueLoginValidation.php" method="post" novalidate>
    <h2>Log In</h2>
    <span class="error-msg"><?= e($loginError) ?></span>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>Email
        <input type="email" name="UserEmail" value="<?= e($userEmail) ?>">
    </label>
    <label>Password <input type="password" name="UserPassword"></label>
    <label><input type="checkbox" name="RememberMe" value="1"> Remember me for 7 days</label>
    <button type="submit">Log In</button>
    <p>No account? <a href="../View/catalogueRegister.php">Register</a></p>
</form>
<?php require __DIR__ . "/catalogueFooter.php"; ?>
