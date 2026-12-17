<?php
require_once __DIR__ . '/database.php';

$requestId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$requestId) {
    die("Invalid reservation request.");
}

// โหมด API สำหรับให้ JS เรียกเช็กสถานะแบบเรียลไทม์
if (isset($_GET['api']) && $_GET['api'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

    $stmt = $conn->prepare("SELECT status FROM reservations WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $requestId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if (!$row) {
        echo json_encode(['ok' => false, 'status' => null]);
        exit;
    }

    echo json_encode([
        'ok'     => true,
        'status' => $row['status']
    ]);
    exit;
}

// โหมดแสดงผลหน้าเว็บปกติ
$stmt = $conn->prepare(
    "SELECT id, fullname, date, start_time,
            end_time, people, purpose, status
     FROM reservations
     WHERE id = ?"
);

$stmt->bind_param("i", $requestId);
$stmt->execute();

$result = $stmt->get_result();
$request = $result->fetch_assoc();

$stmt->close();

if (!$request) {
    die("Reservation not found.");
}

$statusInfo = [
    'Pending' => [
        'icon'        => '⏳',
        'label'       => 'Waiting for Approval',
        'color'       => 'pending',
        'description' => 'Your request is waiting for administrator approval.'
    ],
    'Approved' => [
        'icon'        => '✓',
        'label'       => 'Approved',
        'color'       => 'approved',
        'description' => 'Your reservation has been approved.'
    ],
    'Rejected' => [
        'icon'        => '✕',
        'label'       => 'Rejected',
        'color'       => 'rejected',
        'description' => 'Your reservation request was not approved.'
    ]
];

$currentStatus = $statusInfo[$request['status']]
    ?? $statusInfo['Pending'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>207 Room | Booking Status</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: #f5f8fc;
    color: #293d55;
    min-height: 100vh;
}

.navbar {
    background: white;
    padding: 23px 8%;
    border-bottom: 1px solid #edf1f6;
}

.logo {
    font-size: 22px;
    font-weight: 800;
    color: #4d91cc;
}

.logo span {
    color: #293d55;
}

.container {
    max-width: 650px;
    margin: 65px auto;
    padding: 0 20px;
}

.card {
    background: white;
    border: 1px solid #eaf0f6;
    border-radius: 22px;
    padding: 40px;
    text-align: center;
    box-shadow: 0 10px 35px rgba(45,80,120,.05);
}

.icon {
    font-size: 45px;
    margin-bottom: 18px;
}

h1 {
    font-size: 29px;
    margin-bottom: 12px;
}

.description {
    font-size: 13px;
    color: #91a1b2;
    line-height: 1.8;
}

.status {
    display: inline-block;
    padding: 11px 20px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    margin: 25px 0;
}

.pending {
    background: #fff4df;
    color: #c99135;
}

.approved {
    background: #e5f7ed;
    color: #369568;
}

.rejected {
    background: #fff0f0;
    color: #d16b6b;
}

.details {
    text-align: left;
    background: #f8fafd;
    padding: 22px;
    border-radius: 13px;
    margin-top: 15px;
}

.details p {
    font-size: 12px;
    margin-bottom: 14px;
    color: #71869c;
}

.details strong {
    color: #293d55;
}

.details p:last-child {
    margin-bottom: 0;
}

.btn {
    display: inline-block;
    margin-top: 25px;
    background: #5b9ed8;
    color: white;
    padding: 14px 25px;
    border-radius: 11px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

.btn:hover {
    background: #4388c5;
}

footer {
    text-align: center;
    color: #a5b3c2;
    font-size: 11px;
    padding: 25px;
}

@media(max-width: 500px) {
    .card {
        padding: 28px 20px;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">207 <span>ROOM.</span></div>
</nav>

<main class="container">

    <div class="card">

        <div class="icon" id="status-icon">
            <?= htmlspecialchars($currentStatus['icon']) ?>
        </div>

        <h1>Reservation Status</h1>

        <p class="description">
            Your reservation request has been received.
        </p>

        <div class="status <?= htmlspecialchars($currentStatus['color']) ?>" id="status-badge">
            <?= htmlspecialchars($currentStatus['label']) ?>
        </div>

        <p class="description" id="status-description">
            <?= htmlspecialchars($currentStatus['description']) ?>
        </p>

        <div class="details">

            <p>Request ID:
                <strong>#<?= (int)$request['id'] ?></strong>
            </p>

            <p>Full Name:
                <strong><?= htmlspecialchars($request['fullname']) ?></strong>
            </p>

            <p>Reservation Date:
                <strong><?= htmlspecialchars($request['date']) ?></strong>
            </p>

            <p>Time:
                <strong>
                    <?= htmlspecialchars($request['start_time']) ?>
                    -
                    <?= htmlspecialchars($request['end_time']) ?>
                </strong>
            </p>

            <p>Participants:
                <strong><?= (int)$request['people'] ?> People</strong>
            </p>

            <p>Purpose:
                <strong><?= htmlspecialchars($request['purpose']) ?></strong>
            </p>

        </div>

        <a href="index.php" class="btn">
            Back to Home
        </a>

    </div>

</main>

<footer>
    © 2026 207 ROOM. ALL RIGHTS RESERVED.
</footer>

<script>
const requestId = <?= (int)$request['id'] ?>;
const statusMap = <?= json_encode($statusInfo, JSON_UNESCAPED_UNICODE) ?>;

const iconEl = document.getElementById('status-icon');
const badgeEl = document.getElementById('status-badge');
const descEl = document.getElementById('status-description');

function renderStatus(status) {
    const info = statusMap[status] || statusMap['Pending'];
    iconEl.textContent = info.icon;
    badgeEl.className = `status ${info.color}`;
    badgeEl.textContent = info.label;
    descEl.textContent = info.description;

    // ถ้าอนุมัติหรือปฏิเสธแล้ว ไม่ต้องยิงเช็กซ้ำอีก
    return status === 'Approved' || status === 'Rejected';
}

let timer = null;

async function checkStatus() {
    try {
        const res = await fetch(`status.php?api=1&id=${requestId}`, {
            cache: 'no-store'
        });
        if (!res.ok) return;

        const data = await res.json();
        if (data.ok && data.status) {
            const isDone = renderStatus(data.status);
            if (isDone && timer) {
                clearInterval(timer);
            }
        }
    } catch (err) {
        console.error('Failed to check status:', err);
    }
}

const initialDone = renderStatus(<?= json_encode($request['status']) ?>);
if (!initialDone) {
    timer = setInterval(checkStatus, 3000);
    checkStatus();
}
</script>

</body>
</html>