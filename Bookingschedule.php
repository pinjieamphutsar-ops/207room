
<?php
// ============================================
// 207 ROOM - BOOKING SCHEDULE
// ============================================

date_default_timezone_set('Asia/Bangkok');

require_once __DIR__ . '/database.php';

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

$tableName = "bookings";

// ============================================
// CHECK DATABASE TABLE
// ============================================

$tableCheck = $conn->query("SHOW TABLES LIKE '$tableName'");

if (!$tableCheck || $tableCheck->num_rows === 0) {
    die("Booking table not found.");
}

// ============================================
// CHECK DATABASE COLUMNS
// ============================================

$columns = [];

$columnResult = $conn->query("SHOW COLUMNS FROM `$tableName`");

if (!$columnResult) {
    die("Unable to check database columns.");
}

while ($col = $columnResult->fetch_assoc()) {
    $columns[] = $col['Field'];
}

// Date column
$dateColumn = in_array('booking_date', $columns)
    ? 'booking_date'
    : (in_array('date', $columns) ? 'date' : null);

if (!$dateColumn) {
    die("Date column not found.");
}

// Required columns
$requiredColumns = [
    'fullname',
    'start_time',
    'end_time',
    'status'
];

foreach ($requiredColumns as $column) {
    if (!in_array($column, $columns)) {
        die("Missing database column: " . htmlspecialchars($column));
    }
}

// Optional columns
$hasPeople = in_array('people', $columns);
$hasComputerNo = in_array('computer_no', $columns);

// Find admin remark column
$remarkColumn = null;

$possibleRemarkColumns = [
    'admin_remark',
    'remark',
    'rejection_reason',
    'reject_reason'
];

foreach ($possibleRemarkColumns as $col) {
    if (in_array($col, $columns)) {
        $remarkColumn = $col;
        break;
    }
}

// ============================================
// GET BOOKINGS
// ============================================

$sql = "SELECT *
        FROM `$tableName`
        WHERE status IN ('Pending', 'Approved', 'Rejected')
        ORDER BY `$dateColumn` ASC, start_time ASC";

$result = $conn->query($sql);

if (!$result) {
    die("Database query failed.");
}

$bookings = [];

while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

// ============================================
// HELPER FUNCTIONS
// ============================================

function e($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function formatBookingDate($date) {
    $timestamp = strtotime($date);

    return $timestamp
        ? date('d M Y', $timestamp)
        : '-';
}

function formatBookingTime($time) {
    $timestamp = strtotime($time);

    return $timestamp
        ? date('H:i', $timestamp)
        : '-';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>207 Room | Booking Schedule</title>

<meta http-equiv="refresh" content="5">

<style>

/* ============================================
   GLOBAL
============================================ */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f8ff;
    color: #172b4d;
}

/* ============================================
   NAVBAR
============================================ */

.navbar {
    background: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

.logo {
    font-size: 23px;
    font-weight: 800;
    color: #1756a9;
}

.logo span {
    color: #73a9e8;
}

.back {
    text-decoration: none;
    color: #2865aa;
    font-size: 14px;
    font-weight: 600;
}

.back:hover {
    color: #103f80;
}

/* ============================================
   MAIN CONTAINER
============================================ */

.container {
    max-width: 1350px;
    margin: 55px auto;
    padding: 0 20px;
}

/* ============================================
   HEADING
============================================ */

.heading {
    text-align: center;
    margin-bottom: 35px;
}

.tag {
    color: #4285cc;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 3px;
    margin-bottom: 12px;
}

.heading h1 {
    font-size: 38px;
    margin-bottom: 12px;
}

.heading p {
    color: #718096;
    font-size: 14px;
}

/* ============================================
   STATUS LEGEND
============================================ */

.legend {
    display: flex;
    justify-content: center;
    gap: 25px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.legend span {
    font-size: 13px;
    color: #52657c;
}

.dot {
    display: inline-block;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    margin-right: 6px;
}

.pending-dot {
    background: #f0ad32;
}

.approved-dot {
    background: #24a36a;
}

.rejected-dot {
    background: #e5484d;
}

/* ============================================
   TABLE CARD
============================================ */

.table-card {
    background: white;
    border-radius: 18px;
    padding: 28px;
    box-shadow: 0 8px 30px rgba(30,80,140,.07);
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    gap: 12px;
}

.table-header h2 {
    font-size: 19px;
}

.live {
    font-size: 11px;
    color: #219767;
    background: #e6f8ef;
    padding: 8px 13px;
    border-radius: 20px;
    font-weight: bold;
}

/* ============================================
   TABLE
============================================ */

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1050px;
}

th {
    background: #edf5ff;
    color: #2864a7;
    font-size: 12px;
    padding: 17px 14px;
    text-align: center;
    white-space: nowrap;
}

td {
    padding: 17px 14px;
    border-bottom: 1px solid #edf1f6;
    font-size: 13px;
    color: #43546b;
    text-align: center;
}

tr:hover td {
    background: #f8fbff;
}

/* ============================================
   STATUS
============================================ */

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.status.Pending {
    background: #fff4d9;
    color: #b77a0c;
}

.status.Approved {
    background: #e0f7e9;
    color: #16824d;
}

.status.Rejected {
    background: #fde8e8;
    color: #d93036;
}

/* ============================================
   COMPUTER NUMBER
============================================ */

.pc-badge {
    display: inline-block;
    padding: 7px 12px;
    background: #e7f1ff;
    color: #2878d0;
    border-radius: 8px;
    font-weight: bold;
    font-size: 12px;
}

.not-assigned {
    color: #9aa8ba;
    font-size: 12px;
}

/* ============================================
   ADMIN REMARK
============================================ */

.remark-text {
    display: inline-block;
    max-width: 240px;
    min-width: 130px;
    padding: 10px 12px;
    background: #fff0f0;
    color: #d93036;
    border-radius: 8px;
    font-size: 12px;
    line-height: 1.7;
    text-align: left;
    overflow-wrap: anywhere;
}

.no-remark {
    color: #9aa8ba;
    font-size: 12px;
}

/* ============================================
   EMPTY STATE
============================================ */

.empty {
    text-align: center;
    padding: 55px 15px;
    color: #8a9aaf;
}

.empty-icon {
    font-size: 40px;
    margin-bottom: 12px;
}

/* ============================================
   FOOTER
============================================ */

footer {
    text-align: center;
    padding: 35px 15px;
    color: #91a0b3;
    font-size: 11px;
}

/* ============================================
   RESPONSIVE
============================================ */

@media(max-width:600px) {

    .heading h1 {
        font-size: 29px;
    }

    .table-card {
        padding: 17px;
    }

    .table-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .navbar {
        padding: 17px 5%;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">
        207 <span>ROOM.</span>
    </div>

    <a href="index.php" class="back">
        ← Back to Home
    </a>

</nav>


<!-- MAIN -->

<main class="container">

    <div class="heading">

        <div class="tag">
            SELF LEARNING SPACE
        </div>

        <h1>Booking Schedule.</h1>

        <p>
            Check the room reservation schedule before booking.
        </p>

    </div>


    <!-- STATUS LEGEND -->

    <div class="legend">

        <span>
            <i class="dot pending-dot"></i>
            Pending
        </span>

        <span>
            <i class="dot approved-dot"></i>
            Approved
        </span>

        <span>
            <i class="dot rejected-dot"></i>
            Rejected
        </span>

    </div>


    <!-- TABLE CARD -->

    <div class="table-card">

        <div class="table-header">

            <h2>Room 207 Reservations</h2>

            <div class="live">
                ● LIVE UPDATE
            </div>

        </div>


        <div class="table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Booking Date</th>
                        <th>Applicant</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Participants</th>
                        <th>Computer No.</th>
                        <th>Status</th>
                        <th>Admin Remark</th>
                    </tr>

                </thead>


                <tbody>

                <?php if (count($bookings) > 0): ?>

                    <?php foreach ($bookings as $index => $booking): ?>

                    <?php
                    $status = $booking['status'];

                    $adminRemark = (
                        $remarkColumn !== null &&
                        isset($booking[$remarkColumn])
                    )
                        ? trim((string)$booking[$remarkColumn])
                        : '';
                    ?>

                    <tr>

                        <!-- NUMBER -->

                        <td>
                            <?= $index + 1 ?>
                        </td>


                        <!-- DATE -->

                        <td>
                            <?= e(formatBookingDate($booking[$dateColumn])) ?>
                        </td>


                        <!-- APPLICANT -->

                        <td>
                            <?= e($booking['fullname']) ?>
                        </td>


                        <!-- START TIME -->

                        <td>
                            <?= e(formatBookingTime($booking['start_time'])) ?>
                        </td>


                        <!-- END TIME -->

                        <td>
                            <?= e(formatBookingTime($booking['end_time'])) ?>
                        </td>


                        <!-- PARTICIPANTS -->

                        <td>
                            <?= $hasPeople ? e($booking['people']) : '-' ?>
                            People
                        </td>


                        <!-- COMPUTER NUMBER -->

                        <td>

                            <?php if (
                                $status === 'Approved' &&
                                $hasComputerNo &&
                                !empty($booking['computer_no']) &&
                                (int)$booking['computer_no'] >= 1 &&
                                (int)$booking['computer_no'] <= 10
                            ): ?>

                                <span class="pc-badge">

                                    PC-<?= str_pad(
                                        (int)$booking['computer_no'],
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>

                                </span>

                            <?php elseif ($status === 'Pending'): ?>

                                <span class="not-assigned">
                                    Waiting for Approval
                                </span>

                            <?php else: ?>

                                <span class="not-assigned">
                                    Not Assigned
                                </span>

                            <?php endif; ?>

                        </td>


                        <!-- STATUS -->

                        <td>

                            <span class="status <?= e($status) ?>">
                                <?= e($status) ?>
                            </span>

                        </td>


                        <!-- ADMIN REMARK -->

                        <td>

                            <?php if (
                                $status === 'Rejected' &&
                                $adminRemark !== ''
                            ): ?>

                                <span class="remark-text">
                                    <?= nl2br(e($adminRemark)) ?>
                                </span>

                            <?php elseif ($status === 'Rejected'): ?>

                                <span class="no-remark">
                                    No reason provided
                                </span>

                            <?php else: ?>

                                <span class="no-remark">
                                    -
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="9">

                            <div class="empty">

                                <div class="empty-icon">
                                    ♡
                                </div>

                                <h3>No Reservations Yet</h3>

                                <p>
                                    There are currently no room bookings.
                                </p>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</main>


<!-- FOOTER -->

<footer>
    © 2026 207 ROOM | Self Learning Space
</footer>

</body>

</html>

<?php
$conn->close();
?>
