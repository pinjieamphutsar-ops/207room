
<?php
session_start();

// ตรวจสอบว่ามีข้อมูลการจองหรือไม่
if (!isset($_SESSION['booking_confirmation'])) {
    header("Location: index.php");
    exit();
}

$booking = $_SESSION['booking_confirmation'];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation | 207 Space</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f8ff;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 650px;
            background: #ffffff;
            border-radius: 22px;
            padding: 38px;
            box-shadow: 0 15px 45px rgba(30, 75, 140, 0.09);
        }

        .brand {
            color: #2878d0;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 11px;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .success {
            text-align: center;
            padding: 35px 10px 25px;
        }

        .check-icon {
            width: 75px;
            height: 75px;
            background: #dcfce7;
            color: #16a34a;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 38px;
            margin: 0 auto 20px;
        }

        .success h1 {
            color: #166534;
            font-size: 25px;
            margin-bottom: 12px;
        }

        .success p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .status {
            display: inline-block;
            margin-top: 18px;
            padding: 9px 18px;
            background: #fff7ed;
            color: #c2410c;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .details {
            background: #f8fafc;
            border-radius: 14px;
            padding: 23px;
            margin-top: 15px;
        }

        .details h3 {
            font-size: 15px;
            margin-bottom: 18px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row span {
            color: #64748b;
        }

        .detail-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .next {
            margin-top: 25px;
        }

        .next h3 {
            font-size: 15px;
            margin-bottom: 9px;
        }

        .next p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            flex: 1;
            padding: 15px 10px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary {
            background: #2878d0;
            color: white;
        }

        .btn-primary:hover {
            background: #1d5fae;
        }

        .btn-secondary {
            border: 1px solid #dbe3ee;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
        }

        footer {
            text-align: center;
            margin-top: 28px;
            color: #94a3b8;
            font-size: 11px;
        }

        @media (max-width: 500px) {
            .container {
                padding: 25px 20px;
            }

            .success h1 {
                font-size: 21px;
            }

            .buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="brand">207 SPACE</div>
    <div class="subtitle">SELF-LEARNING SPACE RESERVATION</div>

    <div class="success">
        <div class="check-icon">✓</div>

        <h1>Booking Request Submitted!</h1>

        <p>
            Your reservation request has been successfully submitted.
            Please wait for administrator approval.
        </p>

        <div class="status">
            PENDING APPROVAL
        </div>
    </div>

    <div class="details">
        <h3>Booking Details</h3>

        <div class="detail-row">
            <span>Booking ID</span>
            <strong><?= e($booking['booking_id'] ?? '-') ?></strong>
        </div>

        <div class="detail-row">
            <span>Student ID</span>
            <strong><?= e($booking['student_id'] ?? '-') ?></strong>
        </div>

        <div class="detail-row">
            <span>Full Name</span>
            <strong><?= e($booking['fullname'] ?? '-') ?></strong>
        </div>

        <div class="detail-row">
            <span>Booking Date</span>
            <strong><?= e($booking['date'] ?? '-') ?></strong>
        </div>

        <div class="detail-row">
            <span>Time</span>
            <strong>
                <?= e($booking['start_time'] ?? '-') ?>
                -
                <?= e($booking['end_time'] ?? '-') ?>
            </strong>
        </div>

        <div class="detail-row">
            <span>Status</span>
            <strong style="color:#d97706;">Pending</strong>
        </div>
    </div>

    <div class="next">
        <h3>What's Next?</h3>
        <p>
            Your booking is now waiting for administrator review.
            You will receive an email notification once your
            reservation has been approved or rejected.
        </p>
    </div>

    <div class="buttons">
        <a href="track_booking.php" class="btn btn-primary">
            Track My Booking
        </a>

        <a href="index.php" class="btn btn-secondary">
            Back to Home
        </a>
    </div>

    <footer>
        © 2026 207 Space | All Rights Reserved
    </footer>

</div>

</body>
</html>
