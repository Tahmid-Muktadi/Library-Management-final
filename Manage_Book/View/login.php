<?php
require_once __DIR__ . "/../auth.php";
$message = $_SESSION["Message"] ?? "";
unset($_SESSION["Message"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Book - Login</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header><div class="bar"><h1>Manage Book</h1></div></header>
  <main><div class="card">
    <h2>Login</h2>
    <p class="err"><?= e($message) ?></p>
    <form action="../Controller/loginValidation.php" method="post">
      <?= csrfField() ?>
      <label>Username <input name="username" required value="<?= e(textInput($_COOKIE, "RememberedUsername")) ?>"></label>
      <label>Password <input type="password" name="password" required></label>
      <label class="check"><input type="checkbox" name="remember"> Remember my username</label>
      <button class="btn">Login</button>
    </form>
  </div></main>
</body>
</html>
