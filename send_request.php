
<?php
// ============================================
// 207 SPACE - SEND RESERVATION REQUEST
// ============================================

session_start();
require_once __DIR__ . '/database.php';

// ตรวจสอบการเชื่อมต่อฐานข้อมูล
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection error. Please check database.php");
}

$conn->set_charset("utf8mb4");

// รับเฉพาะ POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: user.php");
    exit;
}

// ============================================
// 1. รับข้อมูลจากฟอร์ม
// ============================================

$student_id = trim($_POST['student_id'] ?? '');
$fullname = trim($_POST['fullname'] ?? '');
$department = trim($_POST['department'] ?? '');
$email = trim($_POST['email'] ?? '');

$booking_date = trim($_POST['booking_date'] ?? '');
$start_time = trim($_POST['start_time'] ?? '');
$end_time = trim($_POST['end_time'] ?? '');

$people = (int)($_POST['people'] ?? 0);
$purpose = trim($_POST['purpose'] ?? '');
$additional_details = trim($_POST['additional_details'] ?? '');

// ============================================
// 2. ตรวจสอบข้อมูล
// ============================================

$errors = [];

if ($student_id === '') {
    $errors[] = "Please enter your Student ID.";
}

if ($fullname === '') {
    $errors[] = "Please enter your full name.";
}

if ($department === '') {
    $errors[] = "Please enter your department.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

$dateObject = DateTime::createFromFormat('!Y-m-d', $booking_date);

if (!$dateObject || $dateObject->format('Y-m-d') !== $booking_date) {
    $errors[] = "Invalid booking date.";
}

$startObject = DateTime::createFromFormat('!H:i', $start_time);
$endObject = DateTime::createFromFormat('!H:i', $end_time);

if (!$startObject || $startObject->format('H:i') !== $start_time) {
    $errors[] = "Invalid start time.";
}

if (!$endObject || $endObject->format('H:i') !== $end_time) {
    $errors[] = "Invalid end time.";
}

if ($startObject && $endObject && $endObject <= $startObject) {
    $errors[] = "End time must be later than start time.";
}

if ($people < 1) {
    $errors[] = "Please enter the number of participants.";
}

if ($purpose === '') {
    $errors[] = "Please enter the booking purpose.";
}

if (!empty($errors)) {
    echo "<h2>Booking Error</h2>";
    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
    echo '<a href="user.php">Back to Booking</a>';
    exit;
}

// ============================================
// 3. สร้าง Booking Code และ Tracking Token
// ============================================

$booking_code = '207-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

$tracking_token = bin2hex(random_bytes(32));

// ============================================
// 4. ตรวจสอบเวลาจองซ้ำ
// ============================================

try {

    $conn->begin_transaction();

    $checkSql = "
        SELECT id
        FROM bookings
        WHERE booking_date = ?
        AND status IN ('Pending', 'Approved')
        AND start_time < ?
        AND end_time > ?
        LIMIT 1
        FOR UPDATE
    ";

    $checkStmt = $conn->prepare($checkSql);

    $checkStmt->bind_param(
        "sss",
        $booking_date,
        $end_time,
        $start_time
    );

    $checkStmt->execute();

    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {

        $conn->rollback();

        echo "
        <h2>Booking Unavailable</h2>
        <p>This time slot has already been reserved.</p>
        <p>Please select another time.</p>
        <a href='user.php'>Try Again</a>
        ";

        exit;
    }

    $checkStmt->close();

    // ========================================
    // 5. บันทึกข้อมูลลงฐานข้อมูล
    // ========================================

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
            tracking_token
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?)
    ";

    $insertStmt = $conn->prepare($insertSql);

    $insertStmt->bind_param(
        "ssssssssisss",
        $booking_code,
        $student_id,
        $fullname,
        $department,
        $email,
        $booking_date,
        $start_time,
        $end_time,
        $people,
        $purpose,
        $additional_details,
        $tracking_token
    );

    $insertStmt->execute();

    $conn->commit();

    $insertStmt->close();

    // ========================================
    // 6. แสดงผลการจองสำเร็จ
    // ========================================

    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Booking Submitted | 207 Space</title>

        <style>
            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                background: #f3f7ff;
                font-family: Arial, sans-serif;
                color: #1d2b45;
                padding: 20px;
            }

            .success-card {
                width: 100%;
                max-width: 480px;
                padding: 40px 30px;
                text-align: center;
                background: white;
                border-radius: 22px;
                box-shadow: 0 10px 35px rgba(30, 70, 130, .08);
            }

            .check {
                width: 75px;
                height: 75px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 22px;
                border-radius: 50%;
                background: #e5f8ee;
                color: #20a464;
                font-size: 38px;
            }

            h1 {
                font-size: 25px;
                margin-bottom: 12px;
            }

            p {
                color: #718096;
                line-height: 1.7;
            }

            .booking-code {
                background: #f1f6ff;
                padding: 17px;
                border-radius: 12px;
                margin: 25px 0;
            }

            .booking-code strong {
                display: block;
                color: #2463d3;
                font-size: 21px;
                margin-top: 8px;
            }

            .status {
                display: inline-block;
                background: #fff3d8;
                color: #a56a00;
                padding: 8px 18px;
                border-radius: 30px;
                font-size: 13px;
                font-weight: bold;
            }

            .btn {
                display: block;
                padding: 14px;
                background: #2864d7;
                color: white;
                text-decoration: none;
                border-radius: 12px;
                margin-top: 25px;
                font-weight: bold;
            }

            .btn:hover {
                background: #194eb3;
            }
        </style>
    </head>

    <body>

        <div class="success-card">

            <div class="check">✓</div>

            <h1>Request Submitted!</h1>

            <p>
                Your reservation request has been successfully submitted.
                Please wait for the administrator to review your request.
            </p>

            <div class="booking-code">
                <small>YOUR BOOKING CODE</small>

                <strong>
                    <?php echo htmlspecialchars($booking_code); ?>
                </strong>
            </div>

            <span class="status">PENDING APPROVAL</span>

            <p>
                Your request is currently waiting for admin approval.
            </p>

            <a href="user.php" class="btn">
                Back to Home
            </a>

        </div>

    </body>
    </html>

    <?php

} catch (Throwable $e) {

    $conn->rollback();

    error_log("207 Space Booking Error: " . $e->getMessage());

    echo "
    <h2>Something went wrong</h2>
    <p>Your booking could not be submitted.</p>
    <a href='user.php'>Please try again</a>
    ";

}
?>
