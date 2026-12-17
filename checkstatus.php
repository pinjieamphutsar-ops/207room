
<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/database.php';

if (empty($_SESSION['booking_code'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Booking session not found.'
    ]);
    exit;
}

$bookingCode = $_SESSION['booking_code'];

$stmt = $conn->prepare("
    SELECT booking_code, status, admin_remark
    FROM bookings
    WHERE booking_code = ?
    LIMIT 1
");

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false]);
    exit;
}

$stmt->bind_param("s", $bookingCode);
$stmt->execute();

$result = $stmt->get_result();
$booking = $result->fetch_assoc();

$stmt->close();

if (!$booking) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Booking not found.'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'booking_code' => $booking['booking_code'],
    'status' => $booking['status'],
    'admin_remark' => $booking['admin_remark'] ?? ''
], JSON_UNESCAPED_UNICODE);
