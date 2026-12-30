<?php
include_once __DIR__ . "/../Controller/cpl_session.php";
include_once __DIR__ . "/../Model/cpl_Application.php";
include_once __DIR__ . "/../Model/cpl_Loan.php";
requireStaff();

$today = getToday($conn);
$waiting = 0;
$onLoan = 0;
$tomorrow = 0;
$overdue = 0;

foreach (getAllApplications($conn) as $app) {
    if ($app["status"] === "Pending") {
        $waiting++;
    }
}

foreach (getAllLoans($conn) as $loan) {
    if ($loan["status"] !== "On loan") {
        continue;
    }
    $onLoan++;
    if (daysBetween($today, $loan["due"]) === 1) {
        $tomorrow++;
    }
    if ($today > $loan["due"]) {
        $overdue++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Overview</title>
    <link rel="stylesheet" href="../css/cpl_staff_home.css">
</head>
<body>

<h1>Staff Overview</h1>
<ul class="nav">
    <li><a href="cpl_staff_home.php" aria-current="page">Overview</a></li>
    <li><a href="cpl_applications.php">Applications</a></li>
    <li><a href="cpl_returns.php">Loans and Returns</a></li>
    <li><a href="../Controller/cpl_StaffLogoutController.php">Sign Out</a></li>
</ul>
<hr>

<?php showMessage(); ?>

<div class="table-wrap">
<table border="1" cellpadding="8" cellspacing="0">
    <caption>Today at a glance</caption>
    <tr><th>Waiting applications</th><td id="cWaiting"><?php echo $waiting; ?></td></tr>
    <tr><th>Books on loan</th><td id="cLoans"><?php echo $onLoan; ?></td></tr>
    <tr><th>Due tomorrow</th><td id="cTomorrow"><?php echo $tomorrow; ?></td></tr>
    <tr><th>Overdue</th><td id="cOverdue"><?php echo $overdue; ?></td></tr>
</table>
</div>

<form id="dateForm" action="../Controller/cpl_DateController.php" method="POST">
    <?php echo csrfField(); ?>
    <fieldset>
        <legend>Working Date</legend>
        <p>Change the date to check the day-6 reminder and overdue books.</p>
        <p><label for="work_date">Date</label>
        <input type="date" name="work_date" id="work_date" value="<?php echo e($today); ?>">
        <button type="submit">Set Date</button>
        <button type="submit" id="dateReset" name="reset" value="1">Use Real Date</button></p>
    </fieldset>
</form>

</body>
</html>
