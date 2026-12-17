
<?php
// ============================================
// 207 ROOM - LEARN MORE / BOOKING GUIDE
// ============================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Learn More | 207 ROOM</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: #f5f9ff;
    color: #193b69;
}

/* NAVBAR */

.navbar {
    width: 100%;
    padding: 20px 7%;
    background: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 15px rgba(0,0,0,0.04);
}

.logo {
    font-size: 24px;
    font-weight: 800;
    color: #2563ad;
    letter-spacing: 1px;
}

.nav-links a {
    text-decoration: none;
    color: #426184;
    margin-left: 25px;
    font-size: 14px;
    font-weight: 600;
}

.nav-links a:hover {
    color: #2563ad;
}

/* HERO */

.hero {
    text-align: center;
    padding: 65px 20px 35px;
}

.hero-label {
    display: inline-block;
    background: #e1edff;
    color: #3479cf;
    padding: 8px 22px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
}

.hero h1 {
    font-size: 38px;
    margin: 20px 0 12px;
    color: #174b91;
}

.hero p {
    font-size: 15px;
    line-height: 1.9;
    color: #788ba5;
}

/* GUIDE SECTION */

.guide-section {
    width: 92%;
    max-width: 1000px;
    margin: 0 auto 60px;
}

.guide-card {
    background: white;
    padding: 20px;
    border-radius: 25px;
    border: 1px solid #e2edff;
    box-shadow: 0 10px 35px rgba(40, 101, 181, 0.08);
}

.guide-image {
    display: block;
    width: 100%;
    max-width: 800px;
    height: auto;
    margin: auto;
    border-radius: 15px;
    transition: 0.3s;
}

.guide-image:hover {
    transform: scale(1.01);
}

/* INFORMATION */

.info-section {
    margin-top: 35px;
    padding: 35px 25px;
    background: linear-gradient(135deg, #e8f2ff, #ffffff);
    border-radius: 25px;
    text-align: center;
}

.info-section h2 {
    color: #174b91;
    font-size: 24px;
    margin-bottom: 12px;
}

.info-section p {
    color: #71839c;
    font-size: 14px;
    line-height: 1.9;
}

/* BUTTON */

.book-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 14px 35px;
    background: #3479d4;
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 700;
    font-size: 14px;
    transition: 0.3s;
}

.book-btn:hover {
    background: #174b91;
    transform: translateY(-3px);
}

/* FOOTER */

.footer {
    text-align: center;
    padding: 25px;
    background: white;
    color: #91a4bd;
    font-size: 12px;
}

/* RESPONSIVE */

@media (max-width: 600px) {

    .navbar {
        padding: 18px 5%;
    }

    .nav-links a {
        margin-left: 10px;
        font-size: 12px;
    }

    .hero h1 {
        font-size: 28px;
    }

    .guide-card {
        padding: 8px;
    }

    .info-section h2 {
        font-size: 20px;
    }

}

</style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">207 ROOM</div>

    <div class="nav-links">
        <a href="user.php">Home</a>
        <a href="LearnMore.php">Learn More</a>
    </div>

</nav>


<!-- HERO -->

<section class="hero">

    <span class="hero-label">USER GUIDE</span>

    <h1>Room Booking Guide</h1>

    <p>
        Learn how to reserve the 207 Room.
        <br>
        คู่มือแนะนำขั้นตอนการจองห้อง 207 ROOM
    </p>

</section>


<!-- BOOKING GUIDE IMAGE -->

<section class="guide-section">

    <div class="guide-card">

        <a href="images/booking-guide.png" target="_blank">

            <img
                src="207 ROOM.png"
                alt="207 ROOM.png"
                class="guide-image"
            >

        </a>

    </div>


    <!-- BOOKING INFORMATION -->

    <div class="info-section">

        <h2>Ready to Book Your Room?</h2>

        <p>
            Check the room schedule, complete the reservation form,
            <br>
            and wait for administrator approval.
            <br><br>
            ตรวจสอบตารางการจอง กรอกแบบฟอร์ม
            และรอผู้ดูแลระบบดำเนินการอนุมัติ
        </p>

        <a href="user.php#booking-form" class="book-btn">
            Book a Room →
        </a>

    </div>

</section>


<!-- FOOTER -->

<footer class="footer">
    © 2026 207 ROOM | Self Learning Space
</footer>

</body>
</html>
