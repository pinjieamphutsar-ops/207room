<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$token = $_GET['token'] ?? '';

if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    http_response_code(404);
    exit('ไม่พบรายการจอง');
}

$hash = hash('sha256', $token);

$stmt = $conn->prepare("
    SELECT booking_code, fullname, date, people,
           start_time, end_time, purpose,
           status, admin_note, reviewed_at, created_at
    FROM bookings
    WHERE tracking_token_hash = ?
    LIMIT 1
");

$stmt->bind_param('s', $hash);
$stmt->execute();

$result = $stmt->get_result();
$booking = $result->fetch_assoc();

$stmt->close();

if (!$booking) {
    http_response_code(404);
    exit('ลิงก์ติดตามไม่ถูกต้อง');
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$colors = [
    'Pending' => ['#FEF3C7', '#92400E', 'Waiting for Approval'],
    'Approved' => ['#DCFCE7', '#166534', 'Reservation Approved'],
    'Rejected' => ['#FEE2E2', '#991B1B', 'Reservation Rejected']
];

$color = $colors[$booking['status']];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>207 Room | Booking Status</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    padding: 25px;
    font-family: Arial, sans-serif;
    background: #f3f7fc;
    color: #263445;
}

.container {
    max-width: 620px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 5px 25px #0000000c;
}

h1 { color: #2563a6; }

.status {
    padding: 18px;
    border-radius: 12px;
    margin: 25px 0;
    background: <?= json_encode($color[0]) ?>;
    color: <?= json_encode($color[1]) ?>;
    font-weight: bold;
    text-align: center;
}

.info {
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.note {
    padding: 18px;
    background: #f5f7fb;
    border-radius: 10px;
    margin-top: 20px;
    white-space: pre-wrap;
}

.small {
    color: #888;
    font-size: 12px;
}
</style>
</head>

<body>

<div class="container">

    <h1>207 ROOM</h1>
    <p>Self-Learning Reservation Status</p>

    <div class="status">
        <?= h($color[2]) ?>
    </div>

    <div class="info">
        Booking ID: <strong><?= h($booking['booking_code']) ?></strong>
    </div>

    <div class="info">
        Name: <?= h($booking['fullname']) ?>
    </div>

    <div class="info">
        Date: <?= h($booking['date']) ?>
    </div>

    <div class="info">
        Time:
        <?= h(substr($booking['start_time'], 0, 5)) ?>
        -
        <?= h(substr($booking['end_time'], 0, 5)) ?>
    </div>

    <div class="info">
        People: <?= h($booking['people']) ?>
    </div>

    <div class="info">
        Purpose: <?= h($booking['purpose']) ?>
    </div>

    <div class="note">
        <strong>Admin Note</strong>

        <?= $booking['admin_note'] !== null && $booking['admin_note'] !== ''
            ? h($booking['admin_note'])
            : 'No additional note.' ?>
    </div>

    <p class="small">
        Last reviewed:
        <?= h($booking['reviewed_at'] ?? 'Waiting for review') ?>
    </p>

</div>

</body>
</html>
