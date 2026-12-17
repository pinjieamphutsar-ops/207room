<?php
// ============================================
// 207 ROOM - ADMIN LOGOUT
// ============================================

// ตั้งค่า Timezone
date_default_timezone_set('Asia/Bangkok');

// เริ่มต้น Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ล้างข้อมูล Session ทั้งหมด
$_SESSION = [];

// ลบ Session Cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// ทำลาย Session
session_destroy();

// กลับไปหน้า Admin Login
header('Location: admin.php');
exit;
?>
