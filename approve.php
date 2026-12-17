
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
// CHECK REQUEST
// ============================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method not allowed");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';
$remark = trim($_POST['admin_remark'] ?? '');
$computerNo = filter_input(INPUT_POST, 'computer_no', FILTER_VALIDATE_INT);

if (!$id || !in_array($action, ['Approved', 'Rejected'], true)) {
    exit("Invalid request data.");
}

// ============================================
// REJECTION REQUIRES REMARK
// ============================================

if ($action === 'Rejected' && $remark === '') {
    header("Location: Dashboard.php?update=remark_required");
    exit;
}

// ============================================
// PROCESS RESERVATION
// ============================================

try {

    $conn->begin_transaction();

    // Find pending reservation
    $stmt = $conn->prepare("
        SELECT id, booking_date, start_time, end_time
        FROM bookings
        WHERE id = ?
        AND status = 'Pending'
        FOR UPDATE
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $booking = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$booking) {
        $conn->rollback();
        header("Location: Dashboard.php?update=unchanged");
        exit;
    }

    // ========================================
    // APPROVE
    // ========================================

    if ($action === 'Approved') {

        // Computer selection is required
        if (
            $computerNo === false ||
            $computerNo < 1 ||
            $computerNo > 10
        ) {
            $conn->rollback();
            header("Location: Dashboard.php?update=select_pc");
            exit;
        }

        // Check computer time conflict
        $stmt = $conn->prepare("
            SELECT id
            FROM bookings
            WHERE computer_no = ?
            AND booking_date = ?
            AND status = 'Approved'
            AND id != ?
            AND start_time < ?
            AND end_time > ?
            LIMIT 1
            FOR UPDATE
        ");

        $stmt->bind_param(
            "isiss",
            $computerNo,
            $booking['booking_date'],
            $id,
            $booking['end_time'],
            $booking['start_time']
        );

        $stmt->execute();

        $conflict = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if ($conflict) {
            $conn->rollback();
            header("Location: Dashboard.php?update=no_computer");
            exit;
        }

        // Update as Approved
        $stmt = $conn->prepare("
            UPDATE bookings
            SET status = 'Approved',
                computer_no = ?,
                admin_remark = ?
            WHERE id = ?
            AND status = 'Pending'
        ");

        $stmt->bind_param("isi", $computerNo, $remark, $id);

    }

    // ========================================
    // REJECT
    // ========================================

    else {

        // Reject does not require computer selection
        // Remark is mandatory
        if ($remark === '') {
            $conn->rollback();
            header("Location: Dashboard.php?update=remark_required");
            exit;
        }

        $stmt = $conn->prepare("
            UPDATE bookings
            SET status = 'Rejected',
                computer_no = NULL,
                admin_remark = ?
            WHERE id = ?
            AND status = 'Pending'
        ");

        $stmt->bind_param("si", $remark, $id);
    }

    // ========================================
    // SAVE
    // ========================================

    $stmt->execute();

    $updated = $stmt->affected_rows;

    $stmt->close();

    if ($updated > 0) {

        $conn->commit();

        header("Location: Dashboard.php?update=success");
        exit;

    }

    $conn->rollback();

    header("Location: Dashboard.php?update=unchanged");
    exit;

} catch (mysqli_sql_exception $e) {

    $conn->rollback();

    error_log($e->getMessage());

    http_response_code(500);

    exit("Unable to update reservation. Please check the database.");
}
