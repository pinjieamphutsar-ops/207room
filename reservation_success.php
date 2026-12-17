
<?php
session_start();
date_default_timezone_set('Asia/Bangkok');

// Check reservation session
if (
    empty($_SESSION['booking_success']) ||
    empty($_SESSION['booking_details'])
) {
    header("Location: user.php");
    exit;
}

$booking = $_SESSION['booking_details'];
$bookingCode = $_SESSION['booking_code'] ?? 'N/A';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function formatDate($date) {
    if (!$date) return '-';
    return date('d M Y', strtotime($date));
}

function formatTime($time) {
    if (!$time) return '-';
    return date('H:i', strtotime($time));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Booking Confirmation | 207 ROOM</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: #f4f8fd;
    color: #293d55;
    min-height: 100vh;
}

.navbar {
    background: white;
    padding: 22px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #edf1f6;
}

.logo {
    font-size: 23px;
    font-weight: 800;
    color: #4d91cc;
}

.logo span {
    color: #293d55;
}

.nav-label {
    color: #8b9caf;
    font-size: 12px;
    font-weight: 600;
}

.container {
    max-width: 850px;
    margin: 55px auto;
    padding: 0 20px 60px;
}

.header {
    text-align: center;
    margin-bottom: 35px;
}

.success-icon {
    width: 76px;
    height: 76px;
    margin: 0 auto 20px;
    background: #e5f7ed;
    color: #36a36e;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 39px;
    font-weight: 700;
}

.tag {
    display: inline-block;
    background: #e6f2ff;
    color: #5798d1;
    border-radius: 30px;
    padding: 8px 16px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 16px;
}

h1 {
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 12px;
    letter-spacing: -1px;
}

.subtitle {
    color: #8b9caf;
    font-size: 13px;
    line-height: 1.8;
}

.card {
    background: white;
    border: 1px solid #edf1f6;
    border-radius: 20px;
    padding: 32px;
    margin-bottom: 22px;
    box-shadow: 0 12px 35px rgba(54,91,130,.05);
}

.reference {
    background: #f0f7ff;
    border: 1px solid #deebfa;
    border-radius: 15px;
    padding: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.ref-label {
    font-size: 11px;
    color: #8299b0;
    margin-bottom: 8px;
}

.ref-code {
    font-size: 21px;
    font-weight: 800;
    color: #4d91cc;
    overflow-wrap: anywhere;
}

.pending {
    background: #fff5df;
    color: #c58a24;
    padding: 9px 15px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.section-heading {
    font-size: 16px;
    font-weight: 800;
    color: #354f69;
    padding-bottom: 18px;
    border-bottom: 1px solid #edf1f6;
    margin-bottom: 23px;
}

.details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px 30px;
}

.detail-label {
    font-size: 11px;
    color: #9aaabc;
    margin-bottom: 8px;
}

.detail-value {
    font-size: 13px;
    color: #354e68;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.full {
    grid-column: 1 / -1;
}

.purpose {
    background: #f8fafd;
    padding: 15px;
    border-radius: 10px;
    line-height: 1.8;
    font-weight: 500;
}

.status-box {
    background: #f8fbff;
    border: 1px solid #e7eff8;
    padding: 23px;
    border-radius: 15px;
}

.status-title {
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 10px;
}

.status-description {
    color: #8799ac;
    font-size: 12px;
    line-height: 1.8;
}

.timeline {
    margin-top: 23px;
    display: flex;
    gap: 13px;
    align-items: flex-start;
}

.timeline-icon {
    background: #e7f2ff;
    color: #5798d1;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
}

.timeline-text {
    font-size: 12px;
    color: #72879c;
    line-height: 1.7;
}

.timeline-text strong {
    display: block;
    color: #354e68;
}

.buttons {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

.btn {
    flex: 1;
    padding: 16px;
    text-align: center;
    text-decoration: none;
    border-radius: 11px;
    font-size: 12px;
    font-weight: 800;
    transition: .2s;
}

.btn-primary {
    background: linear-gradient(135deg,#70afe5,#4b91cf);
    color: white;
}

.btn-secondary {
    background: #edf4fb;
    color: #5885ad;
}

.btn:hover {
    transform: translateY(-2px);
}

.footer {
    text-align: center;
    padding: 25px;
    font-size: 11px;
    color: #a4b2c0;
}

@media(max-width:600px) {
    .container {
        margin-top: 35px;
    }

    .card {
        padding: 23px 18px;
    }

    .details-grid {
        grid-template-columns: 1fr;
        gap: 22px;
    }

    .full {
        grid-column: auto;
    }

    .reference {
        flex-direction: column;
        align-items: flex-start;
    }

    h1 {
        font-size: 25px;
    }

    .buttons {
        flex-direction: column;
    }
}

/* REAL-TIME STATUS */

.pending {
    background: #fff5df;
    color: #c58a24;
    padding: 9px 15px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.approved {
    background: #e2f8eb;
    color: #21965a;
    padding: 9px 15px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.rejected {
    background: #fee8e8;
    color: #d34444;
    padding: 9px 15px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.admin-remark {
    display: none;
    margin-top: 20px;
    padding: 18px;
    border-radius: 12px;
    background: #f0f7ff;
    border: 1px solid #deebfa;
    color: #354e68;
    font-size: 13px;
    line-height: 1.8;
}

.status-box {
    transition: .3s ease;
}

.status-indicator {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 12px;
    font-size: 12px;
    color: #8b9caf;
}

.status-indicator .dot {
    width: 8px;
    height: 8px;
    background: #36a36e;
    border-radius: 50%;
}

</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">207 <span>ROOM.</span></div>
    <div class="nav-label">BOOKING CONFIRMATION</div>
</nav>

<main class="container">

    <div class="header">

        <div class="success-icon">✓</div>

        <div class="tag">RESERVATION SUBMITTED</div>

        <h1>Booking Confirmation</h1>

        <p class="subtitle">
            Your reservation request has been received successfully.<br>
            Please review your booking details below.
        </p>

    </div>

    <!-- BOOKING REFERENCE -->

    <div class="card">

        <div class="reference">

            <div>
                <div class="ref-label">BOOKING REFERENCE</div>
                <div class="ref-code">
                    <?= e($bookingCode) ?>
                </div>
            </div>

            <div class="pending">
                ● PENDING
            </div>

        </div>

    </div>

    <!-- STUDENT INFORMATION -->

    <div class="card">

        <div class="section-heading">
            01. Student Information
        </div>

        <div class="details-grid">

            <div>
                <div class="detail-label">Student ID</div>
                <div class="detail-value">
                    <?= e($booking['student_id'] ?? '-') ?>
                </div>
            </div>

            <div>
                <div class="detail-label">Full Name</div>
                <div class="detail-value">
                    <?= e($booking['fullname'] ?? '-') ?>
                </div>
            </div>

            <div>
                <div class="detail-label">Faculty / Department</div>
                <div class="detail-value">
                    <?= e($booking['department'] ?? '-') ?>
                </div>
            </div>

            <div>
                <div class="detail-label">Email Address</div>
                <div class="detail-value">
                    <?= e($booking['email'] ?? '-') ?>
                </div>
            </div>

        </div>

    </div>

    <!-- RESERVATION DETAILS -->

    <div class="card">

        <div class="section-heading">
            02. Reservation Details
        </div>

        <div class="details-grid">

            <div>
                <div class="detail-label">Booking Date</div>
                <div class="detail-value">
                    <?= e(formatDate($booking['date'] ?? '')) ?>
                </div>
            </div>

            <div>
                <div class="detail-label">Number of People</div>
                <div class="detail-value">
                    <?= e($booking['people'] ?? '-') ?> People
                </div>
            </div>

            <div>
                <div class="detail-label">Start Time</div>
                <div class="detail-value">
                    <?= e(formatTime($booking['start_time'] ?? '')) ?>
                </div>
            </div>

            <div>
                <div class="detail-label">End Time</div>
                <div class="detail-value">
                    <?= e(formatTime($booking['end_time'] ?? '')) ?>
                </div>
            </div>

            <div class="full">
                <div class="detail-label">Purpose of Reservation</div>
                <div class="detail-value purpose">
                    <?= nl2br(e($booking['purpose'] ?? '-')) ?>
                </div>
            </div>

        </div>

    </div>

    <!-- APPROVAL STATUS -->

    <div class="card">

        <div class="section-heading">
            03. Reservation Status
        </div>

        <div class="status-box">

            <div class="status-title">
                Your request is being reviewed.
            </div>

            <div class="status-description">
                Your reservation is currently waiting for administrator approval.
                You will receive a notification by email when your reservation
                has been approved or rejected.
            </div>

            <div class="timeline">

                <div class="timeline-icon">✓</div>

                <div class="timeline-text">
                    <strong>Request Submitted</strong>
                    Your booking information has been received.
                </div>

            </div>

            <div class="timeline">

                <div class="timeline-icon">◷</div>

                <div class="timeline-text">
                    <strong>Wait for Approval</strong>
                    Please wait for the administrator to review your request.
                </div>

            </div>

            <div class="timeline">

                <div class="timeline-icon">✉</div>

                <div class="timeline-text">
                    <strong>Check Booking Schedule</strong>
                  Visit the Booking Schedule page to check your reservation status  
                </div>

            </div>

        </div>

        <div class="buttons">

            <a href="index.php" class="btn btn-secondary">
                ← Back to Home
            </a>

            <a href="user.php" class="btn btn-primary">
                New Reservation +
            </a>

        </div>

    </div>

</main>

<footer class="footer">
    © <?= date('Y') ?> 207 ROOM | Self Learning Space
</footer>

<script>
let previousStatus = 'Pending';
let checkingStatus = true;

async function checkReservationStatus() {

    if (!checkingStatus) return;

    try {

        const response = await fetch('check_status.php', {
            method: 'GET',
            cache: 'no-store',
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Unable to check status');
        }

        const data = await response.json();

        if (!data.success) {
            throw new Error('Booking not found');
        }

        const status = data.status;

        const badge = document.getElementById('bookingStatus');
        const title = document.getElementById('statusTitle');
        const description = document.getElementById('statusDescription');
        const decisionIcon = document.getElementById('decisionIcon');
        const decisionTitle = document.getElementById('decisionTitle');
        const decisionDescription = document.getElementById('decisionDescription');
        const remark = document.getElementById('adminRemark');
        const remarkText = document.getElementById('remarkText');

        badge.className = '';
        badge.classList.add(status.toLowerCase());

        if (status === 'Pending') {

            badge.textContent = '● PENDING';

            title.textContent = 'Your request is being reviewed.';

            description.textContent =
                'Your reservation is waiting for administrator approval.';

            decisionIcon.textContent = '◷';
            decisionTitle.textContent = 'Waiting for Administrator';
            decisionDescription.textContent =
                'Your request is pending review.';

        } else if (status === 'Approved') {

            badge.textContent = '● APPROVED';

            title.textContent = 'Your reservation has been approved!';

            description.textContent =
                'Congratulations! Your room reservation has been approved.';

            decisionIcon.textContent = '✓';
            decisionTitle.textContent = 'Reservation Approved';
            decisionDescription.textContent =
                'The administrator has approved your request.';

        } else if (status === 'Rejected') {

            badge.textContent = '● REJECTED';

            title.textContent = 'Your reservation was rejected.';

            description.textContent =
                'Unfortunately, your reservation request could not be approved.';

            decisionIcon.textContent = '✕';
            decisionTitle.textContent = 'Reservation Rejected';
            decisionDescription.textContent =
                'The administrator has rejected your request.';

        } else {
            throw new Error('Unknown reservation status');
        }

        if (data.admin_remark && data.admin_remark.trim() !== '') {

            remark.style.display = 'block';
            remarkText.textContent = data.admin_remark;

        } else {

            remark.style.display = 'none';

        }

        // Stop polling when a final decision is made
        if (status === 'Approved' || status === 'Rejected') {

            checkingStatus = false;

            document.getElementById('liveIndicator').innerHTML =
                '<span class="dot"></span> Status updated';

        }

        previousStatus = status;

    } catch (error) {

        console.error('Reservation status error:', error);

    }
}

// Check immediately and repeat every 3 seconds
checkReservationStatus();

const statusTimer = setInterval(() => {

    if (!checkingStatus) {
        clearInterval(statusTimer);
        return;
    }

    checkReservationStatus();

}, 3000);

</script>


</body>
</html>
