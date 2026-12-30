<?php
include_once __DIR__ . "/../Controller/cpl_session.php";
include_once __DIR__ . "/../Model/cpl_Loan.php";
include_once __DIR__ . "/../Model/cpl_Setting.php";
requireStaff();

$today = getToday($conn);
$onLoan = [];
$returned = [];
$reminders = [];
foreach (getAllLoans($conn) as $loan) {
    if ($loan["status"] === "Returned") {
        $returned[] = $loan;
        continue;
    }
    $onLoan[] = $loan;
    if (daysBetween($today, $loan["due"]) === 1) {
        $reminders[] = $loan;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans and Returns</title>
    <link rel="stylesheet" href="../css/cpl_returns.css">
</head>
<body>

<h1>Loans and Returns</h1>
<ul class="nav">
    <li><a href="cpl_staff_home.php">Overview</a></li>
    <li><a href="cpl_applications.php">Applications</a></li>
    <li><a href="cpl_returns.php" aria-current="page">Loans and Returns</a></li>
    <li><a href="../Controller/cpl_StaffLogoutController.php">Sign Out</a></li>
</ul>
<hr>

<?php showMessage(); ?>

<div class="table-wrap">
<table border="1" cellpadding="8" cellspacing="0">
    <caption>Books currently on loan</caption>
    <thead>
        <tr><th>Loan No.</th><th>Token</th><th>Member</th><th>Book</th><th>Collected</th><th>Return by</th><th>State</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php foreach ($onLoan as $loan): ?>
        <tr>
            <td><?php echo loanNo($loan["id"]); ?></td>
            <td><?php echo e($loan["token"]); ?></td>
            <td><?php echo e($loan["fullname"] . " (" . $loan["member_id"] . ")"); ?></td>
            <td><?php echo e($loan["title"]); ?></td>
            <td><?php echo prettyDate($loan["collected"]); ?></td>
            <td><?php echo prettyDate($loan["due"]); ?></td>
            <td><?php echo $today > $loan["due"] ? "Overdue" : "On loan"; ?></td>
            <td>
                <form action="../Controller/cpl_ReturnController.php" method="POST">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $loan["id"]; ?>">
                    <button type="submit">Return</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($onLoan)): ?>
        <tr><td colspan="8">No books are on loan.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

<h2>Reminders for tomorrow</h2>
<ol id="remindList"><?php foreach ($reminders as $loan): ?><li><?php echo e($loan["fullname"] . " (" . $loan["member_id"] . ") must return " . $loan["title"] . " on " . prettyDate($loan["due"]) . "."); ?></li><?php endforeach; ?></ol>

<div class="table-wrap">
<table border="1" cellpadding="8" cellspacing="0">
    <caption>Returned books</caption>
    <thead>
        <tr><th>Loan No.</th><th>Member</th><th>Book</th><th>Returned on</th><th>Result</th></tr>
    </thead>
    <tbody>
    <?php foreach ($returned as $loan): ?>
        <tr>
            <td><?php echo loanNo($loan["id"]); ?></td>
            <td><?php echo e($loan["fullname"] . " (" . $loan["member_id"] . ")"); ?></td>
            <td><?php echo e($loan["title"]); ?></td>
            <td><?php echo prettyDate($loan["returned_on"]); ?></td>
            <td><?php echo $loan["returned_on"] > $loan["due"] ? "Returned late" : "Returned on time"; ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($returned)): ?>
        <tr><td colspan="5">No returns yet.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
