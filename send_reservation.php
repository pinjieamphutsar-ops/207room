
<?php
// ==============================================
// 207 ROOM - SEND RESERVATION
// Self Learning Space Reservation System
// ==============================================

session_start();
date_default_timezone_set('Asia/Bangkok');

// ==============================================
// DATABASE CONNECTION
// ==============================================

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "room207_db";

$conn = new mysqli(
    $db_host,
    $db_user,
    $db_pass,
    $db_name
);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    header("Location: user.php?status=error");
    exit;
}

$conn->set_charset("utf8mb4");

// ==============================================
// CHECK REQUEST METHOD
// ==============================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $conn->close();
    header("Location: user.php");
    exit;
}

// ==============================================
// GET FORM DATA
// ==============================================

$student_id = trim($_POST['student_id'] ?? '');
$fullname   = trim($_POST['fullname'] ?? '');
$department = trim($_POST['department'] ?? '');
$email      = trim($_POST['email'] ?? '');
$date       = trim($_POST['date'] ?? '');
$start_time = trim($_POST['start_time'] ?? '');
$end_time   = trim($_POST['end_time'] ?? '');

$people = filter_var(
    $_POST['people'] ?? null,
    FILTER_VALIDATE_INT
);

$purpose = trim($_POST['purpose'] ?? '');

$additional_details = null;

// ==============================================
// VALIDATE REQUIRED FIELDS
// ==============================================

if (
    $student_id === '' ||
    $fullname === '' ||
    $department === '' ||
    $email === '' ||
    $date === '' ||
    $start_time === '' ||
    $end_time === '' ||
    $purpose === '' ||
    $people === false ||
    $people === null ||
    $people < 1 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    $conn->close();
    header("Location: user.php?status=error");
    exit;
}

// ==============================================
// VALIDATE DATE
// ==============================================

$dateObject = DateTime::createFromFormat('!Y-m-d', $date);

if (
    !$dateObject ||
    $dateObject->format('Y-m-d') !== $date ||
    $date < date('Y-m-d')
) {
    $conn->close();
    header("Location: user.php?status=error");
    exit;
}

// ==============================================
// VALIDATE TIME
// ==============================================

$startObject = DateTime::createFromFormat('!H:i', $start_time);
$endObject = DateTime::createFromFormat('!H:i', $end_time);

if (
    !$startObject ||
    !$endObject ||
    $startObject->format('H:i') !== $start_time ||
    $endObject->format('H:i') !== $end_time ||
    $end_time <= $start_time
) {
    $conn->close();
    header("Location: user.php?status=error");
    exit;
}

// ==============================================
// PREVENT PAST RESERVATION
// ==============================================

if (
    $date === date('Y-m-d') &&
    $start_time <= date('H:i')
) {
    $conn->close();
    header("Location: user.php?status=error");
    exit;
}

// ==============================================
// CHECK TIME CONFLICT
// ==============================================

$checkSql = "
    SELECT id
    FROM bookings
    WHERE booking_date = ?
      AND status IN ('Pending', 'Approved')
      AND start_time < ?
      AND end_time > ?
    LIMIT 1
";

$checkStmt = $conn->prepare($checkSql);

if (!$checkStmt) {
    error_log($conn->error);
    $conn->close();
    header("Location: user.php?status=error");
    exit;
}

$checkStmt->bind_param(
    "sss",
    $date,
    $end_time,
    $start_time
);

$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {

    $checkStmt->close();
    $conn->close();

    header("Location: user.php?status=error");
    exit;
}

$checkStmt->close();

// ==============================================
// GENERATE BOOKING CODE
// ==============================================

$booking_code = '207-' . date('Ymd') . '-' .
                strtoupper(bin2hex(random_bytes(3)));

$tracking_token = bin2hex(random_bytes(32));

$status = 'Pending';
$admin_remark = null;

// ==============================================
// INSERT RESERVATION INTO DATABASE
// ==============================================

$insertSql = "
    INSERT INTO bookings (
        booking_code,
        student_id,
        fullname,
        department,
        email,
        booking_date,
        start_time,
        end_time,
        people,
        purpose,
        additional_details,
        status,
        admin_remark,
        tracking_token
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
";

$stmt = $conn->prepare($insertSql);

if (!$stmt) {
    error_log("Insert prepare failed: " . $conn->error);
    $conn->close();
    header("Location: user.php?status=error");
    exit;
}

$stmt->bind_param(
    "ssssssssisssss",
    $booking_code,
    $student_id,
    $fullname,
    $department,
    $email,
    $date,
    $start_time,
    $end_time,
    $people,
    $purpose,
    $additional_details,
    $status,
    $admin_remark,
    $tracking_token
);

// ==============================================
// EXECUTE INSERT
// ==============================================

if ($stmt->execute()) {

    $booking_id = $stmt->insert_id;

    // Close database resources
    $stmt->close();
    $conn->close();

    // ==========================================
    // SAVE SUCCESSFUL BOOKING DETAILS IN SESSION
    // ==========================================

    $_SESSION['booking_success'] = true;

    $_SESSION['booking_id'] = $booking_id;

    $_SESSION['booking_code'] = $booking_code;

    $_SESSION['tracking_token'] = $tracking_token;

    $_SESSION['booking_details'] = [
        'student_id' => $student_id,
        'fullname' => $fullname,
        'department' => $department,
        'email' => $email,
        'date' => $date,
        'start_time' => $start_time,
        'end_time' => $end_time,
        'people' => $people,
        'purpose' => $purpose
    ];

    // ==========================================
    // REDIRECT TO BOOKING CONFIRMATION PAGE
    // ==========================================

    header("Location: reservation_success.php");
    exit;

} else {

    error_log("Reservation insert failed: " . $stmt->error);

    $stmt->close();
    $conn->close();

    header("Location: user.php?status=error");
    exit;
}

?>
