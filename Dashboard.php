
<?php
session_start();
date_default_timezone_set('Asia/Bangkok');

require_once __DIR__ . '/database.php';

// ============================================
// ADMIN AUTHENTICATION
// ============================================

if (
    !isset($_SESSION['admin_logged_in']) ||
    $_SESSION['admin_logged_in'] !== true ||
    ($_SESSION['admin_role'] ?? '') !== 'admin'
) {
    header("Location: admin.php");
    exit;
}

if (!isset($conn) || $conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

// ============================================
// HELPER
// ============================================

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// ============================================
// RESERVATION DATA
// ============================================

$sql = "
    SELECT *
    FROM bookings
    ORDER BY created_at DESC, id DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Database Error: " . e($conn->error));
}

// ============================================
// STATISTICS
// ============================================

$total = 0;
$pending = 0;
$approved = 0;
$rejected = 0;

$countQueries = [
    'total' => "SELECT COUNT(*) AS total FROM bookings",
    'pending' => "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Pending'",
    'approved' => "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Approved'",
    'rejected' => "SELECT COUNT(*) AS total FROM bookings WHERE status = 'Rejected'"
];

foreach ($countQueries as $key => $query) {
    $res = $conn->query($query);

    if ($res) {
        $$key = (int)$res->fetch_assoc()['total'];
    }
}

// ============================================
// COMPUTER OVERVIEW
// PC-01 TO PC-10 ARE USER COMPUTERS
// ============================================

$computers = [];

for ($i = 1; $i <= 10; $i++) {

    $stmt = $conn->prepare("
        SELECT id, fullname, booking_date, start_time, end_time
        FROM bookings
        WHERE computer_no = ?
        AND status = 'Approved'
        AND (
            booking_date = CURDATE()
            OR booking_date > CURDATE()
        )
        ORDER BY booking_date ASC, start_time ASC
        LIMIT 1
    ");

    $stmt->bind_param("i", $i);
    $stmt->execute();

    $computerBooking = $stmt->get_result()->fetch_assoc();

    $computers[] = [
        'number' => $i,
        'booking' => $computerBooking
    ];

    $stmt->close();
}

// ============================================
// NOTIFICATION MESSAGE
// ============================================

$updateMessage = '';
$updateType = 'success';

if (isset($_GET['update'])) {

    switch ($_GET['update']) {

        case 'success':
            $updateMessage = 'Reservation updated successfully.';
            break;

        case 'no_computer':
            $updateMessage = 'This computer is already booked during the selected time.';
            $updateType = 'error';
            break;

        case 'unchanged':
            $updateMessage = 'This reservation has already been processed.';
            $updateType = 'error';
            break;

        case 'remark_required':
            $updateMessage = 'Please enter a reason before rejecting this reservation.';
            $updateType = 'error';
            break;

        case 'select_pc':
            $updateMessage = 'Please select a computer before approving this reservation.';
            $updateType = 'error';
            break;

        case 'error':
            $updateMessage = 'Unable to update reservation. Please try again.';
            $updateType = 'error';
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>207 Room | Admin Dashboard</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f8ff;
    color: #25344a;
}

/* HEADER */

.header {
    background: white;
    padding: 22px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

.logo {
    font-size: 25px;
    font-weight: bold;
    color: #2878d0;
}

.logo span {
    color: #8dbcf0;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 18px;
}

.admin-label {
    background: #e9f3ff;
    color: #2878d0;
    padding: 9px 16px;
    border-radius: 20px;
    font-size: 13px;
}

.logout {
    text-decoration: none;
    background: #2878d0;
    color: white;
    padding: 10px 17px;
    border-radius: 8px;
    font-size: 13px;
}

/* MAIN */

.container {
    max-width: 1350px;
    margin: 40px auto;
    padding: 0 25px;
}

.welcome h1 {
    font-size: 29px;
    margin-bottom: 10px;
}

.welcome p {
    color: #8493a8;
    margin-bottom: 30px;
}

/* NOTIFICATION */

.notice {
    padding: 14px 18px;
    border-radius: 10px;
    margin-bottom: 22px;
    font-size: 14px;
}

.notice.success {
    background: #dcf8eb;
    color: #16845b;
}

.notice.error {
    background: #ffe5e7;
    color: #cc4651;
}

/* STATS */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 35px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 18px rgba(30,80,140,.06);
    border: 1px solid #edf2fa;
}

.stat-title {
    color: #8795a8;
    font-size: 14px;
    margin-bottom: 15px;
}

.stat-number {
    font-size: 34px;
    font-weight: bold;
    color: #2878d0;
}

.stat-card.pending .stat-number {
    color: #e5a328;
}

.stat-card.approved .stat-number {
    color: #22a477;
}

.stat-card.rejected .stat-number {
    color: #e15c65;
}

/* SECTIONS */

.section {
    background: white;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 18px rgba(30,80,140,.05);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}

.section-header h2 {
    font-size: 20px;
}

/* COMPUTER GRID */

.computer-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
}

.computer-card {
    background: #f7faff;
    border: 1px solid #e8eff8;
    border-radius: 13px;
    padding: 18px;
    text-align: center;
    min-width: 0;
}

.computer-card.busy {
    background: #e9f8f0;
    border-color: #bdebd0;
}

.pc-icon {
    font-size: 27px;
    margin-bottom: 10px;
}

.pc-name {
    font-weight: bold;
    color: #2878d0;
    margin-bottom: 7px;
}

.pc-status {
    font-size: 12px;
    color: #7b8ba1;
    overflow-wrap: anywhere;
}

.computer-card.busy .pc-status {
    color: #16845b;
}

/* TABLE */

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1150px;
}

th {
    background: #edf5ff;
    color: #3979b9;
    font-weight: 600;
    font-size: 13px;
}

th, td {
    padding: 15px 12px;
    border-bottom: 1px solid #edf0f5;
    text-align: center;
    font-size: 13px;
}

td {
    color: #526174;
}

/* STATUS */

.status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    display: inline-block;
}

.status.Pending {
    background: #fff4d8;
    color: #b27a13;
}

.status.Approved {
    background: #dcf8eb;
    color: #16845b;
}

.status.Rejected {
    background: #ffe5e7;
    color: #cc4651;
}

/* COMPUTER BADGE */

.pc-badge {
    display: inline-block;
    background: #e7f1ff;
    color: #2878d0;
    padding: 7px 12px;
    border-radius: 8px;
    font-weight: bold;
}

.not-assigned {
    color: #a0aaba;
    font-size: 12px;
}

/* ACTIONS */

.action-form {
    display: flex;
    gap: 6px;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
}

.action-form select,
.action-form input {
    font-family: Arial, sans-serif;
    font-size: 12px;
    min-height: 34px;
}

.action-form select {
    background: white;
    cursor: pointer;
}

.action-form input {
    width: 135px;
}

button {
    border: none;
    padding: 9px 12px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 12px;
}

.approve {
    background: #dcf8eb;
    color: #16845b;
}

.reject {
    background: #ffe5e7;
    color: #cc4651;
}

button:hover, .logout:hover {
    opacity: .8;
}

/* EMPTY */

.empty {
    text-align: center;
    padding: 45px;
    color: #9aa8ba;
}

.empty h3 {
    margin-bottom: 10px;
}

.footer {
    text-align: center;
    padding: 30px;
    color: #a0adbd;
    font-size: 12px;
}

/* RESPONSIVE */

@media(max-width: 900px) {

    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .computer-grid {
        grid-template-columns: repeat(3, 1fr);
    }

}

@media(max-width: 500px) {

    .stats {
        grid-template-columns: 1fr;
    }

    .computer-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .header {
        padding: 18px;
    }

    .logo {
        font-size: 21px;
    }

    .welcome h1 {
        font-size: 23px;
    }

    .header-right {
        gap: 8px;
    }

    .admin-label {
        padding: 8px 10px;
        font-size: 11px;
    }

    .logout {
        padding: 9px 12px;
    }

    .section {
        padding: 17px;
    }

}

</style>

</head>

<body>

<header class="header">

    <div class="logo">
        207 <span>ROOM.</span>
    </div>

    <div class="header-right">

        <span class="admin-label">
            Administrator
        </span>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>

</header>

<main class="container">

    <div class="welcome">

        <h1>Admin Dashboard</h1>

        <p>
            Manage and monitor Self Learning 207 room reservations.
        </p>

    </div>

    <?php if ($updateMessage !== ''): ?>

        <div class="notice <?= e($updateType) ?>">
            <?= e($updateMessage) ?>
        </div>

    <?php endif; ?>

    <!-- STATISTICS -->

    <div class="stats">

        <div class="stat-card">
            <div class="stat-title">Total Reservations</div>
            <div class="stat-number"><?= $total ?></div>
        </div>

        <div class="stat-card pending">
            <div class="stat-title">Pending Requests</div>
            <div class="stat-number"><?= $pending ?></div>
        </div>

        <div class="stat-card approved">
            <div class="stat-title">Approved</div>
            <div class="stat-number"><?= $approved ?></div>
        </div>

        <div class="stat-card rejected">
            <div class="stat-title">Rejected</div>
            <div class="stat-number"><?= $rejected ?></div>
        </div>

    </div>

    <!-- COMPUTER OVERVIEW -->

    <section class="section">

        <div class="section-header">

            <h2>Computer Overview</h2>

            <span style="color:#8b9aaf;font-size:13px;">
                10 User PCs
            </span>

        </div>

        <div class="computer-grid">

            <?php foreach ($computers as $computer): ?>

                <?php
                    $booking = $computer['booking'];
                    $isBusy = $booking !== null;
                ?>

                <div class="computer-card <?= $isBusy ? 'busy' : '' ?>">

                    <div class="pc-icon">🖥️</div>

                    <div class="pc-name">
                        PC-<?= str_pad($computer['number'], 2, '0', STR_PAD_LEFT) ?>
                    </div>

                    <div class="pc-status">

                        <?php if ($isBusy): ?>

                            Assigned:
                            <?= e($booking['fullname']) ?>

                            <br>

                            <?= e($booking['booking_date']) ?>

                            <br>

                            <?= e($booking['start_time']) ?>
                            -
                            <?= e($booking['end_time']) ?>

                        <?php else: ?>

                            Available

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- RESERVATION REQUESTS -->

    <section class="section">

        <div class="section-header">

            <h2>Reservation Requests</h2>

            <span style="color:#8b9aaf;font-size:13px;">
                <?= $total ?> requests
            </span>

        </div>

        <div class="table-wrap">

        <?php if ($result->num_rows > 0): ?>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Department</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>People</th>
                    <th>Purpose</th>
                    <th>Computer No.</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>

                    <td><?= (int)$row['id'] ?></td>

                    <td><?= e($row['fullname']) ?></td>

                    <td><?= e($row['department']) ?></td>

                    <td><?= e($row['booking_date']) ?></td>

                    <td>
                        <?= e($row['start_time']) ?>
                        -
                        <?= e($row['end_time']) ?>
                    </td>

                    <td><?= e($row['people']) ?></td>

                    <td><?= e($row['purpose']) ?></td>

                    <td>

                        <?php if (
                            $row['status'] === 'Approved' &&
                            !empty($row['computer_no'])
                        ): ?>

                            <span class="pc-badge">
                                PC-<?= str_pad(
                                    (int)$row['computer_no'],
                                    2,
                                    '0',
                                    STR_PAD_LEFT
                                ) ?>
                            </span>

                        <?php else: ?>

                            <span class="not-assigned">
                                Not Assigned
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <span class="status <?= e($row['status']) ?>">
                            <?= e($row['status']) ?>
                        </span>

                    </td>

                    <td>

                    <?php if ($row['status'] === 'Pending'): ?>

                        <form class="action-form"
                              method="POST"
                              action="approve.php">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$row['id'] ?>">

                            <select name="computer_no"
                                    aria-label="Select computer">
                                <option value="">Select PC</option>

                                <?php for ($pc = 1; $pc <= 10; $pc++): ?>

                                    <option value="<?= $pc ?>">
                                        PC-<?= str_pad($pc, 2, '0', STR_PAD_LEFT) ?>
                                    </option>

                                <?php endfor; ?>

                            </select>

                            <input type="text"
                                   name="admin_remark"
                                   placeholder="Reason / Remark"
                                   aria-label="Admin remark">

                            <button class="approve"
                                    type="submit"
                                    name="action"
                                    value="Approved"
                                    onclick="return confirm('Approve this reservation?');">
                                Approve
                            </button>

                            <button class="reject"
                                    type="submit"
                                    name="action"
                                    value="Rejected"
                                    onclick="
                                        const remark = this.form.querySelector('[name=admin_remark]').value.trim();

                                        if (!remark) {
                                            alert('Please enter a reason before rejecting.');
                                            this.form.querySelector('[name=admin_remark]').focus();
                                            return false;
                                        }

                                        return confirm('Reject this reservation?');
                                    ">
                                Reject
                            </button>

                        </form>

                    <?php else: ?>

                        Completed

                    <?php endif; ?>

                    </td>

                </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

        <?php else: ?>

            <div class="empty">

                <h3>No Reservations Yet</h3>

                <p>
                    There are currently no booking requests.
                </p>

            </div>

        <?php endif; ?>

        </div>

    </section>

</main>

<footer class="footer">
    © 2026 207 Room | Self Learning Space
</footer>

</body>

</html>

<?php
$conn->close();
?>
