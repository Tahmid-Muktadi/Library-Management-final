<?php
require_once __DIR__ . "/../catalogueAuth.php";
$errors = $errors ?? [];
$userName = $userName ?? "";
$userEmail = $userEmail ?? "";
require __DIR__ . "/catalogueHeader.php";
?>
<form class="form-box" action="../Controller/catalogueValidate.php" method="post" novalidate>
    <h2>Register</h2>
    <span class="error-msg"><?= e($errors["Form"] ?? "") ?></span>
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <label>Name
        <input type="text" name="UserName" value="<?= e($userName) ?>">
    </label>
    <span class="error-msg"><?= e($errors["UserName"] ?? "") ?></span>
    <label>Email
        <input type="email" name="UserEmail" value="<?= e($userEmail) ?>">
    </label>
    <span class="error-msg"><?= e($errors["UserEmail"] ?? "") ?></span>
    <label>Password <input type="password" name="UserPassword"></label>
    <span class="error-msg"><?= e($errors["UserPassword"] ?? "") ?></span>
    <label>Confirm password <input type="password" name="ConfirmPassword"></label>
    <span class="error-msg"><?= e($errors["ConfirmPassword"] ?? "") ?></span>
    <button type="submit">Create account</button>
    <p>Already registered? <a href="../View/catalogueLogin.php">Log in</a></p>
</form>
<?php require __DIR__ . "/catalogueFooter.php"; ?>
