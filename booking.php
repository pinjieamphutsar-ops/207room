<?php
// 1. เชื่อมต่อฐานข้อมูล MySQL
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "room207_db"; // เปลี่ยนตามชื่อฐานข้อมูลของคุณ

$conn = new mysqli($host,$user, $pass,$dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. จัดการ Action เมื่อ Admin กด อนุมัติ / ปฏิเสธ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $booking_id = intval($_POST['booking_id']);
    $action =$_POST['action']; // 'approved' หรือ 'rejected'
    
    if (in_array($action, ['approved', 'rejected'])) {
        $stmt =$conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $action,$booking_id);
        $stmt->execute();$stmt->close();
    }
    // รีโหลดหน้าเพื่ออัปเดตข้อมูล
    header("Location: bookings.php");
    exit();
}

// 3. ดึงข้อมูลรายการจองทั้งหมด
$sql = "SELECT * FROM bookings ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการจองห้อง 207 - Admin Management</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Prompt -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Prompt', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar ด้านซ้าย -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col justify-between hidden md:flex">
            <div>
                <div class="p-4 flex items-center gap-3 border-b border-slate-800">
                    <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center font-bold text-lg">207</div>
                    <div>
                        <h1 class="font-semibold text-sm leading-tight">จัดการห้อง 207</h1>
                        <p class="text-xs text-slate-400">Admin Management</p>
                    </div>
                </div>

                <nav class="p-3 space-y-1">
                    <a href="admin.php" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-300 rounded-xl hover:bg-slate-800 transition">
                        <i class="fa-solid fa-chart-pie w-5"></i> ภาพรวมระบบ
                    </a>
                    <a href="bookings.php" class="flex items-center gap-3 px-4 py-3 text-sm bg-indigo-600 font-medium text-white rounded-xl shadow-sm">
                        <i class="fa-solid fa-calendar-check w-5"></i> รายการจองห้อง
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-300 rounded-xl hover:bg-slate-800 transition">
                        <i class="fa-solid fa-key w-5"></i> สิทธิ์การใช้งาน
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-300 rounded-xl hover:bg-slate-800 transition">
                        <i class="fa-solid fa-clock-rotate-left w-5"></i> ประวัติการเข้า-ออก
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-slate-700 flex items-center justify-center font-bold text-xs text-slate-300">AD</div>
                    <div class="text-xs">
                        <p class="font-medium text-slate-200">ผู้ดูแลระบบ</p>
                        <p class="text-slate-400 text-[10px]">admin@room207.io</p>
                    </div>
                </div>
                <button class="text-slate-400 hover:text-white transition"><i class="fa-solid fa-arrow-right-from-bracket"></i></button>
            </div>
        </aside>

        <!-- Main Content ด้านขวา -->
        <main class="flex-1 flex flex-col overflow-y-auto bg-gray-50">
            <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">รายการจองห้อง 207 (Bookings)</h2>
                    <p class="text-xs text-gray-500">จัดการข้อมูลการขอใช้ห้อง ค้นหา และตรวจสอบสถานะการอนุมัติ</p>
                </div>
                <div class="flex items-center gap-4">
                    <span id="liveClock" class="bg-slate-100 text-slate-600 px-3 py-1 rounded-full text-xs font-medium border">--:--:--</span>
                </div>
            </header>

            <div class="p-8 space-y-6">

                <!-- Table Section -->
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 border-b border-gray-200 text-gray-500 font-medium">
                                <tr>
                                    <th class="px-6 py-3.5">ผู้ขอจอง</th>
                                    <th class="px-6 py-3.5">วันและเวลา</th>
                                    <th class="px-6 py-3.5">วัตถุประสงค์</th>
                                    <th class="px-6 py-3.5">สถานะ</th>
                                    <th class="px-6 py-3.5 text-right">ดำเนินการ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if ($result &&$result->num_rows > 0): ?>
                                    <?php while($row =$result->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 font-medium text-gray-900">
                                                <?= htmlspecialchars($row['user_name']) ?>
                                                <div class="text-xs text-gray-400 font-normal"><?= htmlspecialchars($row['user_id'] ?? '-') ?></div>
                                            </td>
                                            <td class="px-6 py-4 text-gray-600">
                                                <?= htmlspecialchars($row['booking_date']) ?><br>
                                                <span class="text-xs text-gray-400"><?= htmlspecialchars($row['start_time']) ?> - <?= htmlspecialchars($row['end_time']) ?></span>
                                            </td>
                                            <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($row['purpose']) ?></td>
                                            <td class="px-6 py-4">
                                                <?php if ($row['status'] == 'pending'): ?>
                                                    <span class="px-2.5 py-1 bg-amber-50 text-amber-600 text-xs font-medium rounded-full border border-amber-200">รออนุมัติ</span>
                                                <?php elseif ($row['status'] == 'approved'): ?>
                                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 text-xs font-medium rounded-full border border-emerald-200">อนุมัติแล้ว</span>
                                                <?php else: ?>
                                                    <span class="px-2.5 py-1 bg-rose-50 text-rose-600 text-xs font-medium rounded-full border border-rose-200">ปฏิเสธ</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <?php if ($row['status'] == 'pending'): ?>
                                                    <form method="POST" class="inline-flex gap-2">
                                                        <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                                        <button type="submit" name="action" value="approved" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded-lg transition">อนุมัติ</button>
                                                        <button type="submit" name="action" value="rejected" class="px-3 py-1.5 bg-gray-100 hover:bg-rose-50 hover:text-rose-600 text-gray-600 text-xs font-medium rounded-lg transition">ปฏิเสธ</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-xs text-gray-400">เรียบร้อย</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="p-12 text-center">
                                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                                                <i class="fa-solid fa-inbox text-2xl"></i>
                                            </div>
                                            <h3 class="text-gray-700 font-semibold mb-1">ไม่มีข้อมูลการจองในขณะนี้</h3>
                                            <p class="text-xs text-gray-400">รายการจองห้อง 207 ใหม่จะปรากฏขึ้นที่นี่เมื่อมีผู้ส่งข้อมูลเข้ามา