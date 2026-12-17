
<?php

require_once __DIR__ . '/config/database.php';

$password = 'ตั้งรหัสผ่านแอดมินของคุณ';

$hash = password_hash($password, PASSWORD_DEFAULT);

// ใช้ Admin เพียงหนึ่งบัญชี
$count = $conn->query("SELECT COUNT(*) AS total FROM admins");
$total = (int)$count->fetch_assoc()['total'];

if ($total === 0) {

    $stmt = $conn->prepare(
        "INSERT INTO admins (password_hash) VALUES (?)"
    );

    $stmt->bind_param('s', $hash);
    $stmt->execute();

    echo "Admin created successfully.";

} else {

    echo "Admin already exists.";

}

?>
