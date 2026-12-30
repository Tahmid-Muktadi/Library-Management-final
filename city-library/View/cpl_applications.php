<?php
include_once __DIR__ . "/../Controller/cpl_session.php";
include_once __DIR__ . "/../Model/cpl_Application.php";
requireStaff();

$waiting = [];
$decided = [];
foreach (getAllApplications($conn) as $app) {
    if ($app["status"] === "Pending") {
        $waiting[] = $app;
    } else {
        $decided[] = $app;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications</title>
    <link rel="stylesheet" href="../css/cpl_applications.css">
</head>
<body>

<h1>Applications</h1>
<ul class="nav">
    <li><a href="cpl_staff_home.php">Overview</a></li>
    <li><a href="cpl_applications.php" aria-current="page">Applications</a></li>
    <li><a href="cpl_returns.php">Loans and Returns</a></li>
    <li><a href="../Controller/cpl_StaffLogoutController.php">Sign Out</a></li>
</ul>
<hr>

<?php showMessage(); ?>

<div class="table-wrap">
<table border="1" cellpadding="8" cellspacing="0">
    <caption>Waiting for a decision</caption>
    <thead>
        <tr><th>No.</th><th>Member</th><th>Book</th><th>Applied on</th><th>Decision</th></tr>
    </thead>
    <tbody>
    <?php foreach ($waiting as $app): ?>
        <tr>
            <td><?php echo applicationNo($app["id"]); ?></td>
            <td><?php echo e($app["fullname"] . " (" . $app["member_id"] . ") " . $app["email"]); ?></td>
            <td><?php echo e($app["title"] . " - " . $app["book_code"]); ?></td>
            <td><?php echo prettyDate($app["applied"]); ?></td>
            <td>
                <form action="../Controller/cpl_ApplicationController.php" method="POST">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $app["id"]; ?>">
                    <button type="submit" name="action" value="approve">Approve</button>
                    <button type="submit" name="action" value="reject">Reject</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($waiting)): ?>
        <tr><td colspan="5">No applications are waiting.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

<br>

<div class="table-wrap">
<table border="1" cellpadding="8" cellspacing="0">
    <caption>Already decided</caption>
    <thead>
        <tr><th>No.</th><th>Member</th><th>Book</th><th>Result</th><th>Token</th></tr>
    </thead>
    <tbody>
    <?php foreach ($decided as $app): ?>
        <tr>
            <td><?php echo applicationNo($app["id"]); ?></td>
            <td><?php echo e($app["fullname"] . " (" . $app["member_id"] . ")"); ?></td>
            <td><?php echo e($app["title"]); ?></td>
            <td><?php echo e($app["status"]); ?></td>
            <td><?php echo $app["status"] === "Approved" ? e($app["token"] . " (until " . prettyDate($app["valid_until"]) . ")") : "-"; ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($decided)): ?>
        <tr><td colspan="5">Nothing decided yet.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
