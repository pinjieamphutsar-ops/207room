
<?php
session_start();
require_once __DIR__ . '/database.php';

// ถ้าล็อกอินแล้ว ให้ไป Dashboard
if (
    isset($_SESSION['admin_logged_in']) &&
    $_SESSION['admin_logged_in'] === true &&
    ($_SESSION['admin_role'] ?? '') === 'admin'
) {
    header("Location: Dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'] ?? '';

    // ตรวจสอบรหัสผ่าน Admin
    if ($password === 'A@wqtRvyes') {

        // สร้าง Session ID ใหม่
        session_regenerate_id(true);

        // กำหนดสิทธิ์ Admin
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_role'] = 'admin';

        // ไปหน้า Dashboard
        header("Location: Dashboard.php");
        exit;

    } else {
        $error = 'รหัสผ่านแอดมินไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง';
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>207 Room | Admin Login</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #eaf3ff, #f5f7fb);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    padding: 20px;
}

.login-box {
    background: #fff;
    padding: 35px 30px;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.10);
    width: 100%;
    max-width: 380px;
    text-align: center;
}

.logo {
    font-size: 48px;
    margin-bottom: 10px;
}

h2 {
    color: #2563a6;
    margin: 0 0 8px;
}

.subtitle {
    color: #777;
    font-size: 14px;
    margin-bottom: 25px;
}

.input-group {
    text-align: left;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    color: #444;
}

input {
    width: 100%;
    padding: 13px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 9px;
    font-size: 15px;
    outline: none;
}

input:focus {
    border-color: #2563a6;
    box-shadow: 0 0 0 3px rgba(37,99,166,0.12);
}

button {
    width: 100%;
    padding: 13px;
    background: #2563a6;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

button:hover {
    background: #1d4f87;
}

.error {
    background: #fee2e2;
    color: #dc2626;
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 18px;
}

.footer {
    margin-top: 22px;
    color: #999;
    font-size: 12px;
}
</style>

</head>

<body>

<form class="login-box" method="POST" action="admin.php">

    <div class="logo">🔐</div>

    <h2>207 Room Admin</h2>

    <div class="subtitle">
        เข้าสู่ระบบจัดการการจองห้อง 207
    </div>

    <?php if ($error !== ''): ?>
        <div class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="input-group">

        <label for="password">รหัสผ่านแอดมิน</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="กรอกรหัสผ่านแอดมิน"
            required
            autofocus
        >

    </div>

    <button type="submit">
        เข้าสู่ระบบ
    </button>

    <div class="footer">
        207 Room Reservation System
    </div>

</form>

</body>
</html>
