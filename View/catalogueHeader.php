<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
    <title>Library Management System</title>
    <link rel="stylesheet" href="../assets/catalogueStyle.css">
    <script src="../assets/catalogueValidation.js" defer></script>
</head>
<body>
<div id="header">
    <img src="../assets/images/catalogueLogo.png" alt="Library Management System logo" width="100">
    <h1>Library Management System</h1>
    <p><i>Find, browse and borrow books easily.</i></p>

    <div id="navigation">
        <a href="../index.html">Home</a> |
        <a href="../View/catalogueBooks.php">Book Catalogue</a> |
        <a href="../manage-books.html">Manage Books</a> |
        <a href="../borrow-return.html">Borrow &amp; Return</a>
    </div>

    <div class="user-bar">
        <?php if (isset($_SESSION["LoggedInId"])) { ?>
            Logged in as <b><?= e($_SESSION["LoggedInName"]) ?></b>
            <form action="../Controller/catalogueLogout.php" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <button type="submit">Log out</button>
            </form>
        <?php } else { ?>
            <p><a class="header-link" href="../View/catalogueLogin.php">Log in</a> |
               <a class="header-link" href="../View/catalogueRegister.php">Register</a></p>
        <?php } ?>
    </div>
</div>
<hr>
