
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ศูนย์นวัตกรรมการเรียนรู้และเทคโนโลยี</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --blue: #438ff0;
    --dark: #18365f;
    --light: #eff6ff;
}

body {
    font-family: 'Inter', sans-serif;
    color: var(--dark);
    background: #f5f9ff;
    overflow-x: hidden;
}

.background {
    position: fixed;
    inset: 0;
    z-index: -2;
    background:
        radial-gradient(circle at 75% 35%, #c6e1ff 0%, transparent 35%),
        radial-gradient(circle at 15% 85%, #dceaff 0%, transparent 40%),
        linear-gradient(135deg, #fbfdff, #eaf3ff);
}

.background::after {
    content: "";
    position: absolute;
    inset: 0;
    opacity: .25;
    background-image: radial-gradient(#6da9ef 1px, transparent 1px);
    background-size: 35px 35px;
}

/* NAVBAR */

nav {
    height: 85px;
    padding: 0 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 23px;
    font-weight: 900;
    letter-spacing: -1px;
    color: #245ba4;
}

.logo span {
    color: #65a9f4;
}

.nav-links {
    display: flex;
    gap: 30px;
}

.nav-links a {
    color: #526d91;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: .3s;
}

.nav-links a:hover {
    color: var(--blue);
}

.nav-book {
    padding: 12px 21px;
    background: white;
    border-radius: 30px;
    box-shadow: 0 5px 20px #8bb9e733;
}

/* HERO */

.hero {
    min-height: 680px;
    padding: 60px 8%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 30px;
}

.hero-content {
    animation: appear 1s ease both;
}

.tag {
    display: inline-block;
    padding: 10px 18px;
    border-radius: 30px;
    background: #e1efff;
    color: #438de5;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 25px;
}

h1 {
    font-size: clamp(42px, 5vw, 68px);
    line-height: 1.08;
    letter-spacing: -3px;
    font-weight: 900;
}

h1 span {
    color: #539bea;
}

.subtitle {
    color: #8298b5;
    font-size: 14px;
    line-height: 1.9;
    margin-top: 23px;
}

.buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 33px;
}

.btn {
    display: inline-block;
    padding: 16px 27px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    transition: .3s;
}

.btn-primary {
    color: white;
    background: linear-gradient(135deg, #3886ef, #70b5fa);
    box-shadow: 0 10px 25px #6fa9ed55;
}

.btn-primary:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px #6fa9ed88;
}

.btn-secondary {
    color: #4388dc;
    background: #ffffffaa;
    border: 1px solid #a2c9f5;
}

.btn-secondary:hover {
    background: white;
    transform: translateY(-4px);
}

/* COMPUTER SCENE */

.computer-scene {
    height: 500px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    perspective: 1100px;
    isolation: isolate;
}

.computer {
    position: relative;
    width: 410px;
    height: 340px;
    transform-style: preserve-3d;
    animation: computerFloat 4s ease-in-out infinite;
    transition: transform .25s ease-out;
    z-index: 2;
}

/* MONITOR */

.monitor {
    position: absolute;
    width: 340px;
    height: 225px;
    left: 35px;
    top: 10px;
    border-radius: 18px;
    padding: 10px;
    background: linear-gradient(145deg, #ffffff, #9bbbe0);
    border: 2px solid white;
    box-shadow:
        0 20px 45px #3977b755,
        inset 0 0 10px #ffffff;
    transform: translateZ(22px);
}

.screen {
    width: 100%;
    height: 100%;
    border-radius: 11px;
    overflow: hidden;
    position: relative;
    background: linear-gradient(145deg, #e9f4ff, #c5dfff);
}

.screen-top {
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 13px;
    background: #ffffffcc;
    font-size: 9px;
    font-weight: 800;
    color: #3067ad;
}

.screen-content {
    padding: 18px;
}

.screen-title {
    font-size: 18px;
    font-weight: 900;
    color: #234b7d;
}

.screen-title span {
    color: #559bf0;
}

.screen-desc {
    font-size: 8px;
    color: #7894b8;
    margin-top: 5px;
}

.screen-cards {
    display: flex;
    gap: 8px;
    margin-top: 16px;
}

.screen-card {
    flex: 1;
    height: 67px;
    border-radius: 8px;
    background: #ffffffbd;
    border: 1px solid white;
    padding: 9px;
    box-shadow: 0 4px 10px #86b4e522;
}

.screen-card small {
    display: block;
    font-size: 7px;
    color: #8298b5;
}

.screen-card strong {
    display: block;
    font-size: 17px;
    color: #438de5;
    margin-top: 7px;
}

.screen-bottom {
    height: 5px;
    width: 80px;
    background: #75a9e9;
    border-radius: 5px;
    margin: 12px auto 0;
}

/* MONITOR STAND */

.stand {
    position: absolute;
    width: 65px;
    height: 70px;
    background: linear-gradient(90deg, #a9c4e6, #f9fcff, #9dbce0);
    top: 228px;
    left: 172px;
    transform: translateZ(8px);
    clip-path: polygon(30% 0, 70% 0, 100% 100%, 0 100%);
}

.stand-base {
    position: absolute;
    width: 160px;
    height: 17px;
    top: 290px;
    left: 125px;
    border-radius: 50%;
    background: linear-gradient(180deg, white, #91b6e1);
    box-shadow: 0 8px 15px #4f87c544;
    transform: translateZ(15px);
}

/* KEYBOARD */

.keyboard {
    position: absolute;
    width: 220px;
    height: 42px;
    top: 307px;
    left: 95px;
    border-radius: 7px;
    transform: rotateX(55deg) translateZ(35px);
    background: linear-gradient(180deg, #ffffff, #b6cce7);
    box-shadow: 0 10px 20px #527eae55;
    border: 1px solid white;
}

.keyboard::after {
    content: "";
    position: absolute;
    inset: 7px;
    border-radius: 3px;
    background: repeating-linear-gradient(
        90deg,
        #a9c5e8 0px,
        #a9c5e8 8px,
        transparent 8px,
        transparent 12px
    );
    opacity: .8;
}

/* MOUSE */

.mouse {
    position: absolute;
    width: 33px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, white, #a9c9ed);
    top: 305px;
    left: 330px;
    transform: rotateX(55deg) translateZ(30px);
    box-shadow: 0 8px 15px #527eae44;
}

/* LIGHT RING */

.light-ring {
    position: absolute;
    width: 450px;
    height: 145px;
    border: 3px solid #78b9ff;
    border-radius: 50%;
    transform: rotate(-20deg);
    box-shadow: 0 0 20px #80c1ff88, inset 0 0 15px #80c1ff66;
    animation: orbit 8s linear infinite;
    pointer-events: none;
    z-index: 3;
}

.light-ring::after {
    content: "";
    position: absolute;
    top: 7px;
    right: 50px;
    width: 13px;
    height: 13px;
    background: white;
    border-radius: 50%;
    box-shadow: 0 0 20px 8px #63a9ff;
}

/* FLOATING OBJECTS */

.orb {
    position: absolute;
    border-radius: 50%;
    background: linear-gradient(135deg, white, #5d9eea);
    box-shadow: 0 5px 20px #68a8ef88;
    animation: float 5s ease-in-out infinite;
    z-index: 4;
}

.orb.one {
    width: 27px;
    height: 27px;
    top: 60px;
    right: 55px;
}

.orb.two {
    width: 17px;
    height: 17px;
    bottom: 80px;
    left: 30px;
    animation-delay: 1s;
}

.orb.three {
    width: 35px;
    height: 35px;
    bottom: 65px;
    right: 35px;
    animation-delay: 2s;
}

.cube-decoration {
    position: absolute;
    width: 28px;
    height: 28px;
    background: linear-gradient(135deg, #a7d4ff, #448be2);
    transform: rotate(35deg);
    box-shadow: 0 8px 20px #65a6e966;
    animation: float 4s ease-in-out infinite;
}

.cube-decoration.one {
    top: 65px;
    left: 55px;
}

.cube-decoration.two {
    bottom: 85px;
    right: 10px;
    animation-delay: 1.5s;
}

.sparkle {
    position: absolute;
    color: #65a9f5;
    font-size: 27px;
    animation: sparkle 2s ease-in-out infinite;
}

.sparkle.one {
    top: 40px;
    left: 120px;
}

.sparkle.two {
    bottom: 90px;
    right: 70px;
    animation-delay: 1s;
}

/* FEATURES */

.features {
    margin: 0 7% 75px;
    padding: 30px 20px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    background: #ffffffb8;
    backdrop-filter: blur(15px);
    border: 1px solid white;
    border-radius: 25px;
    box-shadow: 0 15px 40px #8bb6e522;
}

.feature {
    text-align: center;
    padding: 15px 8px;
    transition: .3s;
}

.feature:hover {
    transform: translateY(-7px);
}

.feature-icon {
    font-size: 30px;
    margin-bottom: 12px;
}

.feature h3 {
    font-size: 13px;
    margin-bottom: 8px;
}

.feature p {
    color: #8ba1bd;
    font-size: 10px;
}

/* FOOTER */

footer {
    text-align: center;
    padding: 30px;
    font-size: 10px;
    letter-spacing: 1px;
    color: #96aac3;
}

/* ANIMATIONS */

@keyframes computerFloat {
    0%, 100% {
        translate: 0 0;
    }
    50% {
        translate: 0 -17px;
    }
}

@keyframes float {
    0%, 100% {
        translate: 0 0;
    }
    50% {
        translate: 0 -20px;
    }
}

@keyframes orbit {
    from { rotate: 0deg; }
    to { rotate: 360deg; }
}

@keyframes sparkle {
    0%, 100% {
        opacity: .3;
        scale: .8;
    }
    50% {
        opacity: 1;
        scale: 1.3;
    }
}

@keyframes appear {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RESPONSIVE */

@media(max-width: 900px) {
    .hero {
        grid-template-columns: 1fr;
        text-align: center;
        padding-top: 45px;
    }

    .buttons {
        justify-content: center;
    }

    .computer-scene {
        min-height: 450px;
    }

    .features {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    nav {
        padding: 0 6%;
    }

    .nav-links {
        display: none;
    }

    .hero {
        padding: 45px 5%;
    }

    h1 {
        font-size: 43px;
    }

    .computer {
        transform: scale(.78);
    }

    .computer-scene {
        height: 390px;
    }

    .light-ring {
        width: 320px;
    }

    .features {
        grid-template-columns: 1fr 1fr;
        margin: 0 5% 40px;
    }
}

/* ACCESSIBILITY */

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
    }
}
</style>
</head>

<body>

<div class="background"></div>

<!-- NAVIGATION -->

<nav>
    <div class="logo">207 <span>ROOM.</span></div>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="#features">About</a>
        <a href="user.php">Book a Room</a>
        <a href="admin.php">Admin</a>
    </div>
</nav>

<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <div class="tag">
            ✦ WELCOME TO 207 ROOM
        </div>

        <h1>
            ศูนย์นวัตกรรมการเรียนรู้และเทคโนโลยี<br>
            <span>Center for Innovation and Learning Technology</span>
        </h1>

        <p class="subtitle">
            Room 207 Reservation System.<br>
            Manage access and bookings in one place.
        </p>

        <div class="buttons">
            <a href="user.php" class="btn btn-primary">
                ♡ Book a Room →
            </a>

           <a href="LearnMore.php" class="btn btn-secondary">✦ Learn More</a>
            </a>

            <a href="Bookingschedule.php" class="btn btn-secondary">✦ Booking schedule</a>
            </a>
        </div>

    </div>

    <!-- 3D COMPUTER -->

    <div class="computer-scene" id="computerScene">

        <div class="orb one"></div>
        <div class="orb two"></div>
        <div class="orb three"></div>

        <div class="cube-decoration one"></div>
        <div class="cube-decoration two"></div>

        <div class="sparkle one">✦</div>
        <div class="sparkle two">✧</div>

        <div class="light-ring"></div>

        <div class="computer" id="computer">

            <!-- SCREEN -->

            <div class="monitor">

                <div class="screen">

                    <div class="screen-top">
                        <span>207 ROOM.</span>
                        <span>SELF LEARNING SPACE</span>
                    </div>

                    <div class="screen-content">

                        <div class="screen-title">
                            Welcome to <span>207 ROOM</span>
                        </div>

                        <div class="screen-desc">
                            Your learning space, one reservation away.
                        </div>

                        <div class="screen-cards">

                            <div class="screen-card">
                                <small>RESERVATIONS</small>
                                <strong>24</strong>
                            </div>

                            <div class="screen-card">
                                <small>AVAILABLE</small>
                                <strong>08</strong>
                            </div>

                            <div class="screen-card">
                                <small>STATUS</small>
                                <strong>OPEN</strong>
                            </div>

                        </div>

                        <div class="screen-bottom"></div>

                    </div>

                </div>

            </div>

            <!-- STAND -->

            <div class="stand"></div>
            <div class="stand-base"></div>

            <!-- KEYBOARD -->

            <div class="keyboard"></div>

            <!-- MOUSE -->

            <div class="mouse"></div>

        </div>

    </div>

</section>

<!-- FEATURES -->

<section class="features" id="features">

    <div class="feature">
        <div class="feature-icon">💻</div>
        <h3>Self Learning Space</h3>
        <p>A space for your learning journey</p>
    </div>

    <div class="feature">
        <div class="feature-icon">📅</div>
        <h3>Book in Advance</h3>
        <p>Plan your time wisely</p>
    </div>

    <div class="feature">
        <div class="feature-icon">⏰</div>
        <h3>Be On Time</h3>
        <p>Make the most of 207</p>
    </div>

    <div class="feature">
        <div class="feature-icon">🛡️</div>
        <h3>Easy & Convenient</h3>
        <p>All in one system</p>
    </div>

</section>

<footer>
    © 2026 207 ROOM. ALL RIGHTS RESERVED.
</footer>

<script>
// Interactive 3D computer follows mouse

const scene = document.getElementById("computerScene");
const computer = document.getElementById("computer");

scene.addEventListener("mousemove", function(e) {

    if (window.innerWidth <= 900) return;

    const rect = scene.getBoundingClientRect();

    const x = (e.clientX - rect.left) / rect.width;
    const y = (e.clientY - rect.top) / rect.height;

    const rotateY = (x - 0.5) * 22;
    const rotateX = (0.5 - y) * 15;

    computer.style.transform =
        `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
});

scene.addEventListener("mouseleave", function() {
    computer.style.transform = "rotateX(0deg) rotateY(0deg)";
});
</script>

</body>
</html>
